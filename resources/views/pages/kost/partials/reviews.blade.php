<div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs space-y-6">
    <div class="flex items-center justify-between pb-4 border-b border-gray-100">
        <div>
            <h3 class="text-lg font-bold text-gray-900">Ulasan Penghuni</h3>
            <p class="text-xs text-gray-500 mt-0.5">Pengalaman jujur dari penghuni yang pernah menyewa kamar ini.</p>
        </div>
        <div class="flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 text-amber-700 rounded-2xl border border-amber-100 font-extrabold text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-4 h-4 text-amber-400">
                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
            </svg>
            <span>{{ $kost->average_rating }}</span>
            <span class="text-xs font-medium text-gray-400">({{ $kost->reviews->count() }} Ulasan)</span>
        </div>
    </div>

    @if($kost->reviews->count() > 0)
        <div class="space-y-4 divide-y divide-gray-100">
            @foreach($kost->reviews as $review)
                <div class="pt-4 first:pt-0 space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-xl bg-primary-100 text-primary-600 flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr($review->tenant->name, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-xs">{{ $review->tenant->name }}</h4>
                                <span class="text-[10px] text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="flex items-center text-amber-400 text-xs">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    ★
                                @else
                                    <span class="text-gray-200">★</span>
                                @endif
                            @endfor
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 leading-relaxed pl-10">
                        "{{ $review->comment }}"
                    </p>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-xs text-gray-400 text-center py-4">Belum ada ulasan tertulis untuk kost ini.</p>
    @endif
</div>