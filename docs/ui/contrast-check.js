// WCAG 2.1 Contrast Checker for PlayRent Design Tokens
// Usage: node docs/ui/contrast-check.js

function hexToRgb(hex) {
  const clean = hex.replace('#', '');
  const full = clean.length === 3
    ? clean.split('').map(c => c + c).join('')
    : clean;
  const num = parseInt(full, 16);
  return [(num >> 16) & 255, (num >> 8) & 255, num & 255];
}

function luminance([r, g, b]) {
  const [rs, gs, bs] = [r, g, b].map(c => {
    const s = c / 255;
    return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
  });
  return 0.2126 * rs + 0.7152 * gs + 0.0722 * bs;
}

function contrast(hex1, hex2) {
  const l1 = luminance(hexToRgb(hex1));
  const l2 = luminance(hexToRgb(hex2));
  const lighter = Math.max(l1, l2);
  const darker = Math.min(l1, l2);
  return (lighter + 0.05) / (darker + 0.05);
}

const checks = [
  // Dark Theme (.theme-dark)
  { theme: 'Dark', pair: '--text (#EDEEF5) on --bg (#0B0D17)', fg: '#EDEEF5', bg: '#0B0D17', min: 4.5 },
  { theme: 'Dark', pair: '--text (#EDEEF5) on --surface (#141829)', fg: '#EDEEF5', bg: '#141829', min: 4.5 },
  { theme: 'Dark', pair: '--text (#EDEEF5) on --surface-2 (#1B2038)', fg: '#EDEEF5', bg: '#1B2038', min: 4.5 },
  { theme: 'Dark', pair: '--muted (#9AA0B8) on --bg (#0B0D17)', fg: '#9AA0B8', bg: '#0B0D17', min: 4.5 },
  { theme: 'Dark', pair: '--muted (#9AA0B8) on --surface (#141829)', fg: '#9AA0B8', bg: '#141829', min: 4.5 },
  { theme: 'Dark', pair: '--muted (#9AA0B8) on --surface-2 (#1B2038)', fg: '#9AA0B8', bg: '#1B2038', min: 4.5 },
  { theme: 'Dark', pair: '--primary-contrast (#14161F) on --primary (#FF5A36)', fg: '#14161F', bg: '#FF5A36', min: 4.5 },
  { theme: 'Dark', pair: '--primary-contrast (#14161F) on --primary-hover (#FF7455)', fg: '#14161F', bg: '#FF7455', min: 4.5 },
  { theme: 'Dark', pair: '--accent-contrast (#FFFFFF) on --accent (#6542F5)', fg: '#FFFFFF', bg: '#6542F5', min: 4.5 },
  { theme: 'Dark', pair: 'Available text (#6EE7B7) on badge bg (#0E2E22)', fg: '#6EE7B7', bg: '#0E2E22', min: 4.5 },
  { theme: 'Dark', pair: 'In-use text (#FCD34D) on badge bg (#2E210A)', fg: '#FCD34D', bg: '#2E210A', min: 4.5 },
  { theme: 'Dark', pair: 'Booked text (#C4B5FD) on badge bg (#231B42)', fg: '#C4B5FD', bg: '#231B42', min: 4.5 },
  { theme: 'Dark', pair: 'Maintenance text (#FDA4AF) on badge bg (#36141D)', fg: '#FDA4AF', bg: '#36141D', min: 4.5 },
  { theme: 'Dark', pair: 'Overdue text (#FFFFFF) on badge bg (#B91C1C)', fg: '#FFFFFF', bg: '#B91C1C', min: 4.5 },

  // Light Theme (:root)
  { theme: 'Light', pair: '--text (#14161F) on --bg (#F6F4EF)', fg: '#14161F', bg: '#F6F4EF', min: 4.5 },
  { theme: 'Light', pair: '--text (#14161F) on --surface (#FFFFFF)', fg: '#14161F', bg: '#FFFFFF', min: 4.5 },
  { theme: 'Light', pair: '--text (#14161F) on --surface-2 (#FBF9F4)', fg: '#14161F', bg: '#FBF9F4', min: 4.5 },
  { theme: 'Light', pair: '--muted (#5E6273) on --bg (#F6F4EF)', fg: '#5E6273', bg: '#F6F4EF', min: 4.5 },
  { theme: 'Light', pair: '--muted (#5E6273) on --surface (#FFFFFF)', fg: '#5E6273', bg: '#FFFFFF', min: 4.5 },
  { theme: 'Light', pair: '--muted (#5E6273) on --surface-2 (#FBF9F4)', fg: '#5E6273', bg: '#FBF9F4', min: 4.5 },
  { theme: 'Light', pair: '--primary-contrast (#FFFFFF) on --primary (#D43816)', fg: '#FFFFFF', bg: '#D43816', min: 4.5 },
  { theme: 'Light', pair: '--primary-contrast (#FFFFFF) on --primary-hover (#B82E10)', fg: '#FFFFFF', bg: '#B82E10', min: 4.5 },
  { theme: 'Light', pair: '--accent-contrast (#FFFFFF) on --accent (#5E3CE8)', fg: '#FFFFFF', bg: '#5E3CE8', min: 4.5 },
  { theme: 'Light', pair: 'Available text (#166534) on badge bg (#DCFCE7)', fg: '#166534', bg: '#DCFCE7', min: 4.5 },
  { theme: 'Light', pair: 'In-use text (#92400E) on badge bg (#FEF3C7)', fg: '#92400E', bg: '#FEF3C7', min: 4.5 },
  { theme: 'Light', pair: 'Booked text (#5B21B6) on badge bg (#EDE9FE)', fg: '#5B21B6', bg: '#EDE9FE', min: 4.5 },
  { theme: 'Light', pair: 'Maintenance text (#9F1239) on badge bg (#FFE4E6)', fg: '#9F1239', bg: '#FFE4E6', min: 4.5 },
  { theme: 'Light', pair: 'Overdue text (#FFFFFF) on badge bg (#B91C1C)', fg: '#FFFFFF', bg: '#B91C1C', min: 4.5 },
];

let failed = 0;
console.log('PlayRent WCAG 2.1 Contrast Audit');
console.log('='.repeat(72));
for (const c of checks) {
  const ratio = contrast(c.fg, c.bg);
  const pass = ratio >= c.min;
  if (!pass) failed++;
  console.log(`[${pass ? 'PASS' : 'FAIL'}] (${c.theme.padEnd(5)}) ${ratio.toFixed(2)}:1 (min ${c.min}:1) | ${c.pair}`);
}
console.log('='.repeat(72));
console.log(`Total: ${checks.length}, Passed: ${checks.length - failed}, Failed: ${failed}`);
process.exit(failed > 0 ? 1 : 0);
