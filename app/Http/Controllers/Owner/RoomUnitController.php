<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\RoomUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomUnitController extends Controller
{
    public function index($kostId)
    {
        $kost = Kost::with(['rooms.units'])->where('owner_id', Auth::id())->findOrFail($kostId);
        $mainRoom = $kost->rooms->first();

        return view('pages.dashboards.owner.kosts.units', compact('kost', 'mainRoom'));
    }

    // Generate otomatis nomor pintu 01, 02, ... sesuai total_rooms
    public function generate($kostId)
    {
        $kost = Kost::with('rooms.units')->where('owner_id', Auth::id())->findOrFail($kostId);
        $mainRoom = $kost->rooms->firstOrFail();

        $existingCount = $mainRoom->units->count();
        for ($i = $existingCount + 1; $i <= $mainRoom->total_rooms; $i++) {
            RoomUnit::create([
                'room_id'     => $mainRoom->id,
                'unit_number' => str_pad($i, 2, '0', STR_PAD_LEFT),
                'status'      => 'empty',
            ]);
        }

        $this->syncAvailableRooms($mainRoom);

        return back()->with('success', 'Slot pintu kamar berhasil disinkronkan!');
    }

    public function update(Request $request, $unitId)
    {
        $unit = RoomUnit::with('room.kost')->findOrFail($unitId);
        abort_if($unit->room->kost->owner_id !== Auth::id(), 403);

        $data = $request->validate([
            'status'         => ['required', 'in:empty,occupied,maintenance'],
            'tenant_name'    => ['nullable', 'string', 'max:100'],
            'tenant_phone'   => ['nullable', 'string', 'max:20'],
            'start_date'     => ['nullable', 'date'],
            'end_date'       => ['nullable', 'date'],
            'payment_status' => ['required', 'in:paid,unpaid'],
            'notes'          => ['nullable', 'string', 'max:500'],
            'unit_number' => ['required', 'string', 'max:30'],
        ]);

        // Jika dikosongkan, bersihkan data penghuni
        if ($data['status'] === 'empty') {
            $data['tenant_name'] = null;
            $data['tenant_phone'] = null;
            $data['start_date'] = null;
            $data['end_date'] = null;
            $data['payment_status'] = 'unpaid';
        }

        $unit->update($data);
        $this->syncAvailableRooms($unit->room);

        return back()->with('success', "Data Kamar {$unit->unit_number} berhasil diperbarui!");
    }

    public function destroy($unitId)
{
    $unit = RoomUnit::with('room.kost')->findOrFail($unitId);
    abort_if($unit->room->kost->owner_id !== Auth::id(), 403);

    $room = $unit->room;
    $unitNumber = $unit->unit_number;
    $unit->delete();

    // Sinkronkan jumlah kamar tersedia & total kamar
    $this->syncAvailableRooms($room);

    return back()->with('success', "Kamar {$unitNumber} berhasil dihapus!");
}

    private function syncAvailableRooms($room)
    {
        $emptyCount = $room->units()->where('status', 'empty')->count();
        $room->update(['available_rooms' => $emptyCount,
                        'total_rooms' => $room->units()->count()]);
    }
}