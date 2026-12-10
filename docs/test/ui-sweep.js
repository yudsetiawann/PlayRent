// Automated UI Layout Sweep for PlayRent (390, 768, 1280, 1920)
// Usage: node docs/test/ui-sweep.js [baseUrl] [outReportPath]

import { spawn } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';

const EDGE_PATH = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const BASE_URL = process.argv[2] || 'http://127.0.0.1:8099';
const REPORT_PATH = process.argv[3] || 'docs/ui/sweep-report.md';

class CDPClient {
  constructor(wsUrl) {
    this.ws = new WebSocket(wsUrl);
    this.id = 0;
    this.pending = new Map();
    this.ready = new Promise((resolve, reject) => {
      this.ws.onopen = resolve;
      this.ws.onerror = reject;
    });
    this.ws.onmessage = (evt) => {
      const msg = JSON.parse(evt.data);
      if (msg.id && this.pending.has(msg.id)) {
        const { resolve, reject } = this.pending.get(msg.id);
        this.pending.delete(msg.id);
        if (msg.error) reject(new Error(msg.error.message));
        else resolve(msg.result);
      }
    };
  }
  async send(method, params = {}) {
    await this.ready;
    const id = ++this.id;
    return new Promise((resolve, reject) => {
      this.pending.set(id, { resolve, reject });
      this.ws.send(JSON.stringify({ id, method, params }));
    });
  }
  close() { this.ws.close(); }
}

async function waitForPort(url, retries = 30) {
  for (let i = 0; i < retries; i++) {
    try { const res = await fetch(url); if (res.ok) return await res.json(); } catch {}
    await new Promise(r => setTimeout(r, 200));
  }
  throw new Error('Edge CDP did not start');
}

async function login(cdp, email, password = 'password') {
  await cdp.send('Page.navigate', { url: BASE_URL + '/login' });
  await new Promise(r => setTimeout(r, 700));
  await cdp.send('Runtime.evaluate', {
    expression: `(() => {
      const e = document.querySelector('input[name="email"]');
      const p = document.querySelector('input[name="password"]');
      const f = document.querySelector('form');
      if (e && p && f) { e.value = ${JSON.stringify(email)}; p.value = ${JSON.stringify(password)}; f.submit(); }
    })()`,
  });
  await new Promise(r => setTimeout(r, 1100));
}

async function checkPage(cdp, urlPath, width) {
  const height = width < 768 ? 844 : 900;
  await cdp.send('Emulation.setDeviceMetricsOverride', { width, height, deviceScaleFactor: 1, mobile: width < 768 });
  await cdp.send('Page.navigate', { url: BASE_URL + urlPath });
  await new Promise(r => setTimeout(r, 650));

  const { result } = await cdp.send('Runtime.evaluate', {
    expression: `(() => {
      const violations = [];
      const docOverflow = document.documentElement.scrollWidth - window.innerWidth;
      if (docOverflow > 1) {
        violations.push('horizontal-overflow: scrollWidth=' + document.documentElement.scrollWidth + ' > innerWidth=' + window.innerWidth);
      }

      // Check header title top padding & visibility
      const header = document.querySelector('header');
      if (header) {
        const hTitle = header.querySelector('h1, h2, span');
        if (hTitle) {
          const r = hTitle.getBoundingClientRect();
          if (r.height > 0 && r.top < 4) {
            violations.push('header-touching-top: top=' + Math.round(r.top));
          }
        }
      }

      // Check cards / pr-panel / pr-surface children bounds & grid sibling overlap
      const cards = document.querySelectorAll('.pr-surface, .pr-surface-raised, .pr-surface-glow, .pr-panel');
      cards.forEach((card, idx) => {
        const cr = card.getBoundingClientRect();
        if (cr.width === 0 || cr.height === 0) return;

        // Check grid children inside card for sibling overlap
        const grids = card.querySelectorAll('.grid');
        grids.forEach(g => {
          const kids = [...g.children].filter(el => {
            const r = el.getBoundingClientRect();
            return r.width > 0 && r.height > 0;
          });
          for (let i = 0; i < kids.length; i++) {
            const a = kids[i].getBoundingClientRect();
            if (a.right > cr.right + 2 || a.left < cr.left - 2) {
              violations.push('grid-child-overflow-card(' + idx + '): child[' + i + '] right=' + Math.round(a.right) + ' cardRight=' + Math.round(cr.right));
            }
            for (let j = i + 1; j < kids.length; j++) {
              const b = kids[j].getBoundingClientRect();
              const overlapX = Math.min(a.right, b.right) - Math.max(a.left, b.left);
              const overlapY = Math.min(a.bottom, b.bottom) - Math.max(a.top, b.top);
              if (overlapX > 2 && overlapY > 2) {
                violations.push('grid-sibling-overlap(' + idx + '): ' + Math.round(overlapX) + 'x' + Math.round(overlapY) + 'px');
              }
            }
          }
        });

        // Check images inside card
        card.querySelectorAll('img').forEach(img => {
          const ir = img.getBoundingClientRect();
          if (ir.width > 0 && (ir.right > cr.right + 2 || ir.left < cr.left - 2)) {
            violations.push('img-overflow-card(' + idx + '): imgRight=' + Math.round(ir.right) + ' cardRight=' + Math.round(cr.right));
          }
        });

        // Check clipped text inside non-scrolling info panels
        card.querySelectorAll('dt, dd, h1, h2, h3, h4, p').forEach(el => {
          if (el.closest('.overflow-x-auto') || el.classList.contains('truncate') || el.classList.contains('line-clamp-2')) return;
          const style = getComputedStyle(el);
          if (style.overflowX === 'hidden' && el.scrollWidth > el.clientWidth + 2) {
            violations.push('clipped-text(' + el.tagName.toLowerCase() + '): ' + (el.textContent || '').trim().slice(0, 30));
          }
        });
      });

      return violations;
    })()`,
    returnByValue: true,
  });

  return result.value || [];
}

const routesByRole = [
  { role: 'guest', urls: ['/', '/katalog/unit', '/katalog/paket', '/login', '/register', '/forgot-password'] },
  { role: 'pelanggan@playrent.test', urls: ['/dashboard', '/katalog/unit', '/pelanggan/booking/baru', '/pelanggan/riwayat-sewa', '/profile'] },
  { role: 'kasir@playrent.test', urls: ['/dashboard', '/rentals', '/rentals/create', '/rentals/1', '/units', '/units/1', '/packages', '/packages/1', '/customers', '/customers/1', '/profile'] },
  { role: 'admin@playrent.test', urls: ['/dashboard', '/admin/reports', '/admin/users', '/admin/users/1', '/admin/roles', '/admin/roles/1', '/units/1', '/packages/1', '/customers/1'] },
];

const widths = [390, 768, 1280, 1920];
const userDataDir = path.join(process.env.TEMP || 'C:\\Temp', 'edge-sweep-' + Date.now());
const edge = spawn(EDGE_PATH, ['--headless=new', '--disable-gpu', '--no-sandbox', '--remote-debugging-port=9236', `--user-data-dir=${userDataDir}`, 'about:blank'], { stdio: 'ignore' });

const rows = [];
let totalViolations = 0;

try {
  const targets = await waitForPort('http://127.0.0.1:9236/json/list');
  const pageTarget = targets.find(t => t.type === 'page') || targets[0];
  const cdp = new CDPClient(pageTarget.webSocketDebuggerUrl);
  await cdp.send('Page.enable');
  await cdp.send('Network.enable');
  await cdp.send('Runtime.enable');

  let currentRole = 'guest';
  for (const group of routesByRole) {
    if (group.role !== currentRole) {
      await cdp.send('Network.clearBrowserCookies');
      if (group.role !== 'guest') await login(cdp, group.role);
      currentRole = group.role;
    }
    const roleLabel = group.role.split('@')[0];
    for (const url of group.urls) {
      for (const w of widths) {
        const v = await checkPage(cdp, url, w);
        totalViolations += v.length;
        rows.push(`| \`${roleLabel}\` \`${url}\` | ${w}px | ${v.length === 0 ? '0 (PASS)' : v.length + ': ' + v.join('; ')} |`);
      }
    }
  }
  cdp.close();
} finally {
  edge.kill();
  try { fs.rmSync(userDataDir, { recursive: true, force: true }); } catch {}
}

const report = `# UI Layout Sweep Report — PlayRent\n\nTotal Pelanggaran: **${totalViolations}**\n\n| Halaman (Peran & Route) | Lebar | Pelanggaran |\n|---|---|---|\n${rows.join('\n')}\n`;
fs.mkdirSync(path.dirname(REPORT_PATH), { recursive: true });
fs.writeFileSync(REPORT_PATH, report);
console.log(`Sweep complete. Total violations: ${totalViolations}. Report saved to ${REPORT_PATH}`);
process.exit(totalViolations > 0 ? 1 : 0);
