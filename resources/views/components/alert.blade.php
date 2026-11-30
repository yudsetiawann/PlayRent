@if (session('success'))
    <div class="mb-5 rounded-2xl bg-sage-50 border border-sage-100 border-b-[3px] border-b-[#B5E2CB] p-4 text-sm text-sage-700 flex items-start gap-3 shadow-warm-sm pr-enter">
        <div class="w-8 h-8 rounded-xl bg-sage-100 text-sage-700 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div class="font-semibold pt-1">
            {{ session('success') }}
        </div>
    </div>
@endif

@if (session('error'))
    <div class="mb-5 rounded-2xl bg-coral-50 border border-coral-200 border-b-[3px] border-b-[#F5B09D] p-4 text-sm text-coral-700 flex items-start gap-3 shadow-warm-sm pr-enter">
        <div class="w-8 h-8 rounded-xl bg-coral-100 text-coral-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div class="font-semibold pt-1">
            {{ session('error') }}
        </div>
    </div>
@endif

@if (session('warning'))
    <div class="mb-5 rounded-2xl bg-honey-50 border border-honey-100 border-b-[3px] border-b-[#F1D08D] p-4 text-sm text-honey-700 flex items-start gap-3 shadow-warm-sm pr-enter">
        <div class="w-8 h-8 rounded-xl bg-honey-100 text-honey-700 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        <div class="font-semibold pt-1">
            {{ session('warning') }}
        </div>
    </div>
@endif

@if (session('status'))
    <div class="mb-5 rounded-2xl bg-[#FFF6EA] border border-[#E8D9C5] border-b-[3px] border-b-[#D5BC9D] p-4 text-sm text-espresso-800 flex items-start gap-3 shadow-warm-sm pr-enter">
        <div class="w-8 h-8 rounded-xl bg-coral-100 text-coral-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div class="font-semibold pt-1">
            {{ session('status') }}
        </div>
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 rounded-2xl bg-coral-50 border border-coral-200 border-b-[3px] border-b-[#F5B09D] p-4 text-sm text-coral-700 shadow-warm-sm pr-enter">
        <div class="flex items-center gap-2.5 font-bold mb-2">
            <div class="w-7 h-7 rounded-lg bg-coral-100 text-coral-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span>Ada beberapa kolom yang perlu dicek lagi:</span>
        </div>
        <ul class="list-disc list-inside space-y-1 text-coral-700 text-xs ml-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
