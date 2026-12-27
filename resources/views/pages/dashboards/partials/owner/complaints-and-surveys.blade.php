@php
    $operationalAnnouncements = ($announcements ?? collect())->where('type', '!=', 'promo');
@endphp

<div id="komplain-survei" class="scroll-mt-8 space-y-6">

    <!-- BARIS 1: KOMPLAIN & JADWAL SURVEI -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- KIRI (7 Kolom): Kelola Komplain & Perbaikan Fasilitas -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-xs space-y-5">
            <div class="flex items-center justify-between gap-3 pb-4 border-b border-gray-100">
                <div>
                    <h3 class="text-base sm:text-lg font-extrabold text-gray-900">Laporan Komplain Penghuni</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Tindak lanjuti keluhan fasilitas kamar dari penyewa aktif.</p>
                </div>
                <span class="px-3 py-1 rounded-xl bg-orange-50 text-primary-600 text-xs font-bold">
                    {{ isset($complaints) ? $complaints->count() : 0 }} Total Tiket
                </span>
            </div>

            @if(isset($complaints) && $complaints->count() > 0)
                <div class="space-y-3.5 max-h-[420px] overflow-y-auto pr-1">
                    @foreach($complaints as $cmp)
                        <div class="p-4 bg-gray-50/90 rounded-2xl border border-gray-100 space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] font-mono font-bold text-gray-700 bg-white px-2.5 py-0.5 rounded-lg border border-gray-200">
                                        {{ $cmp->ticket_code }}
                                    </span>
                                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg bg-orange-50 text-primary-600">
                                        {{ $cmp->category }}
                                    </span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-lg uppercase
                                        {{ $cmp->priority === 'high' ? 'bg-red-100 text-red-700' : ($cmp->priority === 'medium' ? 'bg-amber-100 text-amber-700' : 'bg-gray-200 text-gray-700') }}">
                                        Urgensi: {{ $cmp->priority }}
                                    </span>
                                </div>

                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg uppercase
                                    {{ $cmp->status === 'resolved' ? 'bg-emerald-100 text-emerald-700' : ($cmp->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ $cmp->status === 'resolved' ? 'Selesai' : ($cmp->status === 'in_progress' ? 'Diproses' : 'Menunggu') }}
                                </span>
                            </div>

                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">{{ $cmp->title }}</h4>
                                <p class="text-xs text-gray-600 mt-0.5">{{ $cmp->description }}</p>
                            </div>

                            @if($cmp->photo_path)
                                <div>
                                    <a href="{{ asset('storage/' . $cmp->photo_path) }}" target="_blank"
                                       class="inline-flex items-center gap-1 text-[11px] font-bold text-primary-600 hover:underline">
                                        Lihat Foto Bukti Kerusakan
                                    </a>
                                </div>
                            @endif

                            @if($cmp->owner_response)
                                <div class="p-3 bg-white rounded-xl border border-gray-200/80 text-xs text-gray-700">
                                    <strong class="text-emerald-600">Catatan Anda:</strong> {{ $cmp->owner_response }}
                                </div>
                            @endif

                            <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-gray-200/60">
                                <span class="text-[11px] text-gray-500">
                                    Pelapor: <strong class="text-gray-800">{{ $cmp->tenant->name }}</strong> ({{ $cmp->kost->name }} - {{ $cmp->room->room_name }})
                                </span>

                                <button type="button"
                                    @click="openComplaintModal('/owner/complaints/{{ $cmp->id }}/respond', '{{ $cmp->ticket_code }}', '{{ addslashes($cmp->title) }}', '{{ $cmp->status }}', '{{ addslashes($cmp->owner_response ?? '') }}')"
                                    class="px-3.5 py-1.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-[11px] rounded-xl transition cursor-pointer">
                                    Tanggapi / Update Status
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-10 text-center">
                    <p class="text-xs font-bold text-gray-700">Belum ada laporan keluhan masuk</p>
                    <p class="text-xs text-gray-400 mt-1">Semua fasilitas kamar penghuni dalam kondisi baik.</p>
                </div>
            @endif
        </div>

        <!-- KANAN (5 Kolom): Konfirmasi Jadwal Survei Lokasi -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-xs space-y-5">
            <div class="pb-4 border-b border-gray-100">
                <h3 class="text-base sm:text-lg font-extrabold text-gray-900">Permintaan Survei Lokasi</h3>
                <p class="text-xs text-gray-500 mt-0.5">Konfirmasi jadwal kunjungan calon penyewa ke propertimu.</p>
            </div>

            @if(isset($surveys) && $surveys->count() > 0)
                <div class="space-y-3 max-h-[420px] overflow-y-auto pr-1">
                    @foreach($surveys as $srv)
                        <div class="p-4 bg-gray-50/90 rounded-2xl border border-gray-100 space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h4 class="font-bold text-gray-900 text-sm">{{ $srv->tenant->name }}</h4>
                                    <p class="text-xs text-gray-500">{{ $srv->kost->name }}</p>
                                </div>
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg uppercase
                                    {{ $srv->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($srv->status === 'rejected' ? 'bg-red-100 text-red-600' : 'bg-amber-100 text-amber-700') }}">
                                    {{ $srv->status === 'approved' ? 'Disetujui' : ($srv->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                                </span>
                            </div>

                            <p class="text-xs text-gray-600">
                                Jadwal Kunjungan: <strong class="text-gray-900">{{ date('d M Y', strtotime($srv->survey_date)) }}</strong> • Pukul <strong class="text-gray-900">{{ $srv->survey_time }}</strong>
                            </p>

                            @if($srv->status === 'pending')
                                <div class="grid grid-cols-2 gap-2 pt-1">
                                    <form action="/owner/surveys/{{ $srv->id }}/status" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="w-full py-2 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-[11px] rounded-xl transition cursor-pointer">
                                            Terima Survei
                                        </button>
                                    </form>
                                    <form action="/owner/surveys/{{ $srv->id }}/status" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="w-full py-2 bg-red-50 hover:bg-red-500 text-red-600 hover:text-white font-bold text-[11px] rounded-xl transition cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-10 text-center">
                    <p class="text-xs font-bold text-gray-700">Belum ada permintaan survei</p>
                    <p class="text-xs text-gray-400 mt-1">Jadwal survei dari calon penyewa akan tampil di sini.</p>
                </div>
            @endif
        </div>

    </div>

    <!-- BARIS 2: PAPAN PENGUMUMAN OPERASIONAL PENGHUNI -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-xs space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-base sm:text-lg font-extrabold text-gray-900">Papan Pengumuman Penghuni</h3>
                <p class="text-xs text-gray-500 mt-0.5">Terbitkan jadwal pemeliharaan, aturan kost, atau pemberitahuan operasional untuk penghuni aktif.</p>
            </div>

            @if(isset($kosts) && $kosts->count() > 0)
                <button type="button" @click="announcementModal = true"
                    class="px-4 py-2.5 bg-gray-900 hover:bg-black text-white font-bold text-xs rounded-xl transition cursor-pointer flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Buat Pengumuman</span>
                </button>
            @endif
        </div>

        @if($operationalAnnouncements->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($operationalAnnouncements as $ann)
                    <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/90 flex flex-col justify-between space-y-3">
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-lg
                                    {{ $ann->type === 'urgent' ? 'bg-red-100 text-red-600' : ($ann->type === 'maintenance' ? 'bg-amber-100 text-amber-700' : 'bg-gray-200 text-gray-700') }}">
                                    {{ $ann->type === 'urgent' ? 'Penting' : ($ann->type === 'maintenance' ? 'Pemeliharaan' : 'Info Penghuni') }}
                                </span>
                                <span class="text-[11px] text-gray-400">{{ $ann->created_at->diffForHumans() }}</span>
                            </div>
                            <h4 class="font-bold text-gray-900 text-sm">{{ $ann->title }}</h4>
                            <p class="text-xs text-gray-600 leading-relaxed">{{ $ann->content }}</p>
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-gray-200/60">
                            <span class="text-[11px] font-semibold text-gray-500">{{ $ann->kost->name }}</span>
                            <form action="/owner/announcements/{{ $ann->id }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-bold text-red-500 hover:text-red-700 cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-6 text-center">
                <p class="text-xs font-bold text-gray-700">Belum ada pengumuman operasional</p>
                <p class="text-xs text-gray-400 mt-1">Klik "Buat Pengumuman" untuk menyampaikan jadwal pemeliharaan atau aturan kost.</p>
            </div>
        @endif
    </div>

</div>