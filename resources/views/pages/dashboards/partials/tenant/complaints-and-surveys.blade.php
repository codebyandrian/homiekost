<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-10">

    <!-- KIRI (7 Kolom): Layanan Komplain & Perbaikan Fasilitas -->
    <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-xs space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-lg font-extrabold text-gray-900">Layanan Komplain & Perbaikan</h3>
                <p class="text-xs text-gray-500 mt-0.5">Laporkan kendala fasilitas kamar langsung ke pemilik kost.</p>
            </div>

            @if($bookings->whereIn('status', ['approved', 'active'])->count() > 0)
                <button type="button"
                    @click="complaintModal = true"
                    class="px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition cursor-pointer flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Buat Laporan</span>
                </button>
            @endif
        </div>

        @if(isset($complaints) && $complaints->count() > 0)
            <div class="space-y-3">
                @foreach($complaints as $item)
                    <div class="p-4 bg-gray-50/90 rounded-2xl border border-gray-100 space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="text-[11px] font-mono font-bold text-gray-600 bg-white px-2.5 py-0.5 rounded-lg border border-gray-200">
                                    {{ $item->ticket_code }}
                                </span>
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg bg-orange-50 text-primary-600">
                                    {{ $item->category }}
                                </span>
                            </div>

                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg uppercase
                                {{ $item->status === 'resolved' ? 'bg-emerald-100 text-emerald-700' : ($item->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $item->status === 'resolved' ? 'Selesai Diperbaiki' : ($item->status === 'in_progress' ? 'Sedang Diproses' : 'Menunggu Respon') }}
                            </span>
                        </div>

                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">{{ $item->title }}</h4>
                            <p class="text-xs text-gray-600 mt-0.5">{{ $item->description }}</p>
                        </div>

                        @if($item->owner_response)
                            <div class="p-3 bg-white rounded-xl border border-gray-200/80 text-xs text-gray-700">
                                <strong class="text-primary-600">Tanggapan Pemilik:</strong> {{ $item->owner_response }}
                            </div>
                        @endif

                        <div class="flex items-center justify-between text-[11px] text-gray-400 pt-1">
                            <span>{{ $item->kost->name }} ({{ $item->room->room_name }})</span>
                            <span>{{ $item->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-10 text-center">
                <p class="text-xs font-bold text-gray-700">Belum ada tiket komplain aktif</p>
                <p class="text-xs text-gray-400 mt-1">Jika ada fasilitas kamar yang rusak, klik tombol "Buat Laporan" di atas.</p>
            </div>
        @endif
    </div>

    <!-- KANAN (5 Kolom): Riwayat Jadwal Survei Kost -->
    <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-xs space-y-5">
        <div class="pb-4 border-b border-gray-100">
            <h3 class="text-lg font-extrabold text-gray-900">Jadwal Survei Lokasi</h3>
            <p class="text-xs text-gray-500 mt-0.5">Status janji temu survei kamar secara langsung.</p>
        </div>

        @if(isset($surveys) && $surveys->count() > 0)
            <div class="space-y-3">
                @foreach($surveys as $srv)
                    <div class="p-4 bg-gray-50/90 rounded-2xl border border-gray-100 flex items-center justify-between gap-3">
                        <div class="space-y-1">
                            <h4 class="font-bold text-gray-900 text-xs sm:text-sm">{{ $srv->kost->name }}</h4>
                            <p class="text-[11px] text-gray-500">
                                Jadwal: <strong class="text-gray-800">{{ date('d M Y', strtotime($srv->survey_date)) }}</strong> • Pukul <strong class="text-gray-800">{{ $srv->survey_time }}</strong>
                            </p>
                        </div>

                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-lg uppercase shrink-0
                            {{ $srv->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($srv->status === 'rejected' ? 'bg-red-100 text-red-600' : 'bg-amber-100 text-amber-700') }}">
                            {{ $srv->status === 'approved' ? 'Disetujui' : ($srv->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-10 text-center">
                <p class="text-xs font-bold text-gray-700">Belum ada jadwal survei</p>
                <p class="text-xs text-gray-400 mt-1">Ajukan survei gratis Rp0 langsung dari halaman detail kost.</p>
            </div>
        @endif
    </div>

</div>