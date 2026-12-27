@php
    $rawFacilities = ($mainRoom && !empty($mainRoom->facilities)) ? $mainRoom->facilities : [];

    $grouped = [
        'Fasilitas Dalam Kamar' => [],
        'Fasilitas Kamar Mandi' => [],
        'Fasilitas Bersama'     => [],
        'Parkir'                => [],
    ];

    // Jika data sudah tersimpan dalam format nested array per kategori dari form owner
    if (isset($rawFacilities['kamar']) || isset($rawFacilities['kamar_mandi']) || isset($rawFacilities['bersama']) || isset($rawFacilities['parkir'])) {
        $grouped['Fasilitas Dalam Kamar'] = $rawFacilities['kamar'] ?? [];
        $grouped['Fasilitas Kamar Mandi'] = $rawFacilities['kamar_mandi'] ?? [];
        $grouped['Fasilitas Bersama']     = $rawFacilities['bersama'] ?? [];
        $grouped['Parkir']                = $rawFacilities['parkir'] ?? [];
    } else {
        // Smart auto-grouping dari flat array berdasarkan kata kunci
        foreach ($rawFacilities as $item) {
            $lower = strtolower($item);

            if (str_contains($lower, 'mandi') || str_contains($lower, 'toilet') || str_contains($lower, 'kloset') || str_contains($lower, 'wc') || str_contains($lower, 'shower') || str_contains($lower, 'air panas') || str_contains($lower, 'water heater') || str_contains($lower, 'wastafel') || str_contains($lower, 'keset')) {
                $grouped['Fasilitas Kamar Mandi'][] = $item;
            } elseif (str_contains($lower, 'parkir') || str_contains($lower, 'motor') || str_contains($lower, 'mobil') || str_contains($lower, 'sepeda') || str_contains($lower, 'garasi')) {
                $grouped['Parkir'][] = $item;
            } elseif (
                str_contains($lower, 'tamu') || str_contains($lower, 'makan') ||
                str_contains($lower, 'dapur') || str_contains($lower, 'rokok') ||
                str_contains($lower, 'taman') || str_contains($lower, 'kulkas') ||
                str_contains($lower, 'balkon') || str_contains($lower, 'dispenser') ||
                str_contains($lower, 'security') || str_contains($lower, 'cctv') ||
                str_contains($lower, 'laundry') || str_contains($lower, 'cuci') ||
                str_contains($lower, 'jemur') || str_contains($lower, 'santai') ||
                str_contains($lower, 'bersama')
            ) {
                $grouped['Fasilitas Bersama'][] = $item;
            } else {
                $grouped['Fasilitas Dalam Kamar'][] = $item;
            }
        }
    }
    // Hapus kategori yang itemnya kosong agar tampilan tetap bersih
    $grouped = array_filter($grouped, fn($items) => count($items) > 0);
@endphp

<div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs space-y-6">
    <div>
        <h3 class="text-lg font-bold text-gray-900">Fasilitas Kamar & Properti</h3>
        <p class="text-xs text-gray-500 mt-0.5">Rincian kelengkapan kamar, sanitasi, dan area umum yang tersedia.</p>
    </div>

    @if(count($grouped) > 0)
        <div class="space-y-6">
            @foreach($grouped as $categoryName => $items)
                <div class="space-y-3">
                    <h4 class="text-sm font-bold text-gray-900">{{ $categoryName }}</h4>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($items as $facility)
                            @php $f = strtolower($facility); @endphp

                            <div class="flex items-center gap-3 px-3.5 py-3 bg-gray-50/90 hover:bg-orange-50/40 rounded-2xl border border-gray-100 transition">
                                <div class="w-8 h-8 rounded-xl bg-orange-100/80 text-primary-600 flex items-center justify-center shrink-0">
                                    @if(str_contains($f, 'wifi') || str_contains($f, 'internet'))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 017.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 011.06 0z" />
                                        </svg>
                                    @elseif(str_contains($f, 'ac') || str_contains($f, 'kipas') || str_contains($f, 'pendingin'))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m0-18l-3 3m3-3l3 3m-3 15l-3-3m3 3l3-3M3 12h18M3 12l3-3m-3 3l3 3m15-3l-3-3m3 3l-3 3" />
                                        </svg>
                                    @elseif(str_contains($f, 'kasur') || str_contains($f, 'springbed') || str_contains($f, 'bed') || str_contains($f, 'tidur'))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v11m0-4h18m0 4v-8a2 2 0 00-2-2H8v6m0-6V7a2 2 0 00-2-2H3" />
                                        </svg>
                                    @elseif(str_contains($f, 'lemari') || str_contains($f, 'loker') || str_contains($f, 'pakaian'))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3h14a1 1 0 011 1v16a1 1 0 01-1 1H5a1 1 0 01-1-1V4a1 1 0 011-1zm7 0v18m-3-9h.01M15 12h.01" />
                                        </svg>
                                    @elseif(str_contains($f, 'meja') || str_contains($f, 'kursi') || str_contains($f, 'belajar'))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8h18M4 8v11m16-11v11M4 13h16" />
                                        </svg>
                                    @elseif(str_contains($f, 'tv') || str_contains($f, 'televisi'))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12m-7.5-3v3m3-3v3m-10.125-3h17.25c.621 0 1.125-.504 1.125-1.125V4.875c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125z" />
                                        </svg>
                                    @elseif(str_contains($f, 'jendela') || str_contains($f, 'ventilasi'))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h16v16H4V4zm8 0v16M4 12h16" />
                                        </svg>
                                    @elseif(str_contains($f, 'kartu') || str_contains($f, 'kunci') || str_contains($f, 'akses'))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                                        </svg>
                                    @elseif(str_contains($f, 'mandi') || str_contains($f, 'toilet') || str_contains($f, 'kloset') || str_contains($f, 'shower') || str_contains($f, 'wastafel') || str_contains($f, 'air'))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-1.5 2.5-5 6.5-5 10a5 5 0 0010 0c0-3.5-3.5-7.5-5-10z" />
                                        </svg>
                                    @elseif(str_contains($f, 'dapur') || str_contains($f, 'kulkas') || str_contains($f, 'masak') || str_contains($f, 'dispenser') || str_contains($f, 'makan'))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" />
                                        </svg>
                                    @elseif(str_contains($f, 'security') || str_contains($f, 'cctv') || str_contains($f, 'keamanan'))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                        </svg>
                                    @elseif(str_contains($f, 'parkir') || str_contains($f, 'motor') || str_contains($f, 'mobil') || str_contains($f, 'sepeda'))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                        </svg>
                                    @elseif(str_contains($f, 'laundry') || str_contains($f, 'cuci'))
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                    @endif
                                </div>

                                <span class="text-xs font-semibold text-gray-800 leading-tight">{{ $facility }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-xs text-gray-500">Fasilitas standar lengkap.</p>
    @endif
</div>