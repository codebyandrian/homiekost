<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex flex-wrap justify-between items-center gap-3">
        <div>
            <h3 class="font-extrabold text-gray-900 text-base">Daftar Pengguna Platform</h3>
            <p class="text-xs text-gray-500">{{ $totalOwners }} Mitra Pemilik • {{ $totalTenants }} Penyewa.</p>
        </div>
        <div class="flex gap-1.5">
            <button type="button" @click="userFilter = 'all'" :class="userFilter === 'all' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-600'" class="px-3 py-1.5 rounded-xl text-[11px] font-bold cursor-pointer">Semua</button>
            <button type="button" @click="userFilter = 'owner'" :class="userFilter === 'owner' ? 'bg-primary-500 text-white' : 'bg-gray-100 text-gray-600'" class="px-3 py-1.5 rounded-xl text-[11px] font-bold cursor-pointer">Mitra</button>
            <button type="button" @click="userFilter = 'tenant'" :class="userFilter === 'tenant' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600'" class="px-3 py-1.5 rounded-xl text-[11px] font-bold cursor-pointer">Penyewa</button>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-gray-600">
            <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-[11px] border-b border-gray-100">
                <tr>
                    <th class="py-4 px-6">Nama</th>
                    <th class="py-4 px-6">Email & WA</th>
                    <th class="py-4 px-6">Role</th>
                    <th class="py-4 px-6">Paket / Properti</th>
                    <th class="py-4 px-6">Bergabung</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($allUsers as $u)
                    <tr x-show="userFilter === 'all' || userFilter === '{{ $u->role }}'" class="hover:bg-gray-50/60 transition">
                        <td class="py-4 px-6 font-bold text-gray-900">{{ $u->name }}</td>
                        <td class="py-4 px-6">
                            <span class="block text-gray-800">{{ $u->email }}</span>
                            <span class="text-[11px] text-gray-400">{{ $u->phone ?? '-' }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase
                                {{ $u->role === 'admin' ? 'bg-red-100 text-red-700' : ($u->role === 'owner' ? 'bg-orange-100 text-primary-700' : 'bg-blue-100 text-blue-700') }}">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            @if($u->role === 'owner')
                                <span class="font-bold uppercase text-[10px] text-purple-700">{{ $u->getActivePackage() }}</span>
                                <span class="text-gray-400"> • {{ $u->kosts_count }} Kost</span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-gray-500">{{ $u->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>