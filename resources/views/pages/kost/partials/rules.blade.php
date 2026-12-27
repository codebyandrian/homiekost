@php
    $rawRules = is_array($kost->rules) ? $kost->rules : (json_decode($kost->rules ?? '[]', true) ?: []);
    $specialNote = $rawRules['special_note'] ?? ($rawRules['note'] ?? null);
    $aturanUmum = $rawRules['umum'] ?? [];
    $aturanTamu = $rawRules['tamu'] ?? [];
    $aturanPenghuni = $rawRules['penghuni'] ?? [];
@endphp

<div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs space-y-6">
    <div>
        <h3 class="text-lg font-bold text-gray-900">Tata Tertib</h3>
        <p class="text-xs text-gray-500 mt-0.5">Ketentuan dan peraturan penghuni yang berlaku di properti ini.</p>
    </div>

    <!-- Catatan Khusus -->
    @if(!empty($specialNote))
        <div class="space-y-2">
            <h4 class="text-sm font-bold text-gray-900">Catatan Khusus</h4>
            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed bg-orange-50/50 border border-orange-100 rounded-2xl p-4">
                {{ $specialNote }}
            </p>
        </div>
    @endif

    <!-- Aturan Umum -->
    @if(count($aturanUmum) > 0)
        <div class="space-y-2.5">
            <h4 class="text-sm font-bold text-gray-900">Aturan Umum</h4>
            <div class="space-y-2">
                @foreach($aturanUmum as $rule)
                    @php
                        $text = is_array($rule) ? $rule['text'] : $rule;
                        $type = is_array($rule) ? ($rule['type'] ?? 'info') : 'info';
                    @endphp
                    <div class="flex items-center gap-3 px-4 py-3 bg-gray-50/90 rounded-2xl border border-gray-100 text-xs sm:text-sm font-medium text-gray-700">
                        @if($type === 'allow')
                            <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </span>
                        @elseif($type === 'warn')
                            <span class="w-6 h-6 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </span>
                        @elseif($type === 'deny')
                            <span class="w-6 h-6 rounded-lg bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </span>
                        @else
                            <span class="w-6 h-6 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                            </span>
                        @endif
                        <span>{{ $text }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Aturan Tamu -->
    @if(count($aturanTamu) > 0)
        <div class="space-y-2.5">
            <h4 class="text-sm font-bold text-gray-900">Aturan Tamu</h4>
            <div class="space-y-2">
                @foreach($aturanTamu as $rule)
                    @php
                        $text = is_array($rule) ? $rule['text'] : $rule;
                        $type = is_array($rule) ? ($rule['type'] ?? 'warn') : 'warn';
                    @endphp
                    <div class="flex items-center gap-3 px-4 py-3 bg-gray-50/90 rounded-2xl border border-gray-100 text-xs sm:text-sm font-medium text-gray-700">
                        @if($type === 'deny')
                            <span class="w-6 h-6 rounded-lg bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </span>
                        @else
                            <span class="w-6 h-6 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                        @endif
                        <span>{{ $text }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Aturan Penghuni -->
    @if(count($aturanPenghuni) > 0)
        <div class="space-y-2.5">
            <h4 class="text-sm font-bold text-gray-900">Aturan Penghuni</h4>
            <div class="space-y-2">
                @foreach($aturanPenghuni as $rule)
                    @php
                        $text = is_array($rule) ? $rule['text'] : $rule;
                        $type = is_array($rule) ? ($rule['type'] ?? 'info') : 'info';
                    @endphp
                    <div class="flex items-center gap-3 px-4 py-3 bg-gray-50/90 rounded-2xl border border-gray-100 text-xs sm:text-sm font-medium text-gray-700">
                        @if($type === 'deny')
                            <span class="w-6 h-6 rounded-lg bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </span>
                        @else
                            <span class="w-6 h-6 rounded-lg bg-orange-100 text-primary-600 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                </svg>
                            </span>
                        @endif
                        <span>{{ $text }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>