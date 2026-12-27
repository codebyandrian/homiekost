<div class="bg-white rounded-3xl p-8 sm:p-12 border border-gray-100 shadow-xs text-center max-w-2xl mx-auto space-y-5">
    <div class="w-16 h-16 rounded-2xl {{ $requiredTier === 'Pro' ? 'bg-orange-50 text-primary-600' : 'bg-purple-50 text-purple-600' }} flex items-center justify-center mx-auto">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
        </svg>
    </div>

    <div class="space-y-2">
        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider {{ $requiredTier === 'Pro' ? 'bg-orange-100 text-primary-700' : 'bg-purple-100 text-purple-700' }}">
            Fitur Khusus Paket {{ $requiredTier }}
        </span>
        <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900">{{ $featureTitle }}</h2>
        <p class="text-xs sm:text-sm text-gray-500 leading-relaxed max-w-lg mx-auto">
            {{ $featureDescription }}
        </p>
    </div>

    <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
        <a href="/pricing"
           class="px-6 py-3 {{ $requiredTier === 'Pro' ? 'bg-primary-500 hover:bg-primary-600' : 'bg-gray-900 hover:bg-black' }} text-white font-bold text-xs rounded-xl transition">
            Upgrade ke Paket {{ $requiredTier }} Sekarang
        </a>
        <button type="button" @click="setTab('overview')"
           class="px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition cursor-pointer">
            Kembali ke Ringkasan
        </button>
    </div>
</div>