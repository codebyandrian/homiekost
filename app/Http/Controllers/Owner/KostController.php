<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KostController extends Controller
{
    public function index()
{
    $user = Auth::user();
    $kosts = Kost::with('rooms')
        ->where('owner_id', $user->id)
        ->latest()
        ->get();

    $limits = $user->getPackageLimits();
    $currentKostCount = $kosts->count();
    $canAddKost = $currentKostCount < $limits['max_kosts'];

    return view('pages.dashboards.owner.kosts.index', compact(
        'kosts',
        'limits',
        'currentKostCount',
        'canAddKost'
    ));
}

public function create()
{
    $user = Auth::user();
    $limits = $user->getPackageLimits();
    $currentKostCount = Kost::where('owner_id', $user->id)->count();

    if ($currentKostCount >= $limits['max_kosts']) {
        return redirect('/owner/kosts')->with(
            'error',
            "Kuota properti untuk paket {$limits['name']} kamu sudah penuh ({$currentKostCount}/{$limits['max_kosts']} kost). Upgrade paket kemitraan untuk menambah properti baru."
        );
    }
    

    return view('pages.dashboards.owner.kosts.create', compact('limits'));
}

public function store(Request $request)
    {
        $user = Auth::user();
        $limits = $user->getPackageLimits();
        $currentKostCount = Kost::where('owner_id', $user->id)->count();

        if ($currentKostCount >= $limits['max_kosts']) {
            return redirect('/owner/kosts')->with(
                'error',
                "Batas maksimal properti untuk paket {$limits['name']} ({$limits['max_kosts']} kost) telah tercapai."
            );
        }

        if ((int) $request->total_rooms > $limits['max_rooms_per_kost']) {
            return back()->withInput()->with(
                'error',
                "Paket {$limits['name']} membatasi maksimal {$limits['max_rooms_per_kost']} kamar per properti. Upgrade ke paket Pro atau Enterprise untuk menambah kapasitas kamar."
            );
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:putra,putri,campur'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'room_name' => ['required', 'string', 'max:255'],
            'price_per_month' => ['required', 'numeric', 'min:100000'],
            'total_rooms' => ['required', 'integer', 'min:1'],
            'nearby_campus' => ['nullable', 'string', 'max:255'],
            'image_cover' => ['nullable', 'array'],
            'image_cover.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_room' => ['nullable', 'array'],
            'image_room.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_bathroom' => ['nullable', 'array'],
            'image_bathroom.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_facility' => ['nullable', 'array'],
            'image_facility.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tour_video'   => ['nullable', 'array'],
            'tour_video.*' => ['mimetypes:video/mp4,video/quicktime,video/webm', 'max:20480'],
        ]);

        $slug = Str::slug($request->name) . '-' . Str::random(4);

        $mapRule = function ($text, $defaultType = 'info') {
            $lower = strtolower($text);
            $type = $defaultType;
            if (str_contains($lower, 'dilarang') || str_contains($lower, 'tidak boleh')) {
                $type = 'deny';
            } elseif (str_contains($lower, 'jam malam') || str_contains($lower, 'biaya tambahan')) {
                $type = 'warn';
            } elseif (str_contains($lower, 'akses 24 jam')) {
                $type = 'allow';
            }
            return ['type' => $type, 'text' => $text];
        };

        $rulesData = [
            'special_note' => $request->rule_note,
            'electricity'  => $request->input('electricity', 'token'),
            'umum'         => array_map(fn($r) => $mapRule($r, 'info'), $request->input('rules_umum', [])),
            'tamu'         => array_map(fn($r) => $mapRule($r, 'warn'), $request->input('rules_tamu', [])),
            'penghuni'     => array_map(fn($r) => $mapRule($r, 'info'), $request->input('rules_penghuni', [])),
        ];

        $kost = Kost::create([
            'owner_id' => Auth::id(),
            'name' => $request->name,
            'slug' => $slug,
            'type' => $request->type,
            'description' => $request->description,
            'address' => $request->address,
            'city' => $request->city,
            'nearby_campus' => $request->nearby_campus,
            'rules' => $rulesData,
            'is_verified' => false,
        ]);

        $storeMultiple = function (string $inputName, string $fallback) use ($request) {
            if ($request->hasFile($inputName)) {
                $paths = [];
                foreach ($request->file($inputName) as $file) {
                    $paths[] = asset('storage/' . $file->store('kosts', 'public'));
                }
                return $paths;
            }
            return [$fallback];
        };

        $categorizedImages = [
            'cover'    => $storeMultiple('image_cover', 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80'),
            'room'     => $storeMultiple('image_room', 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80'),
            'bathroom' => $storeMultiple('image_bathroom', 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=800&q=80'),
            'facility' => $storeMultiple('image_facility', 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=800&q=80'),
        ];

        if ($request->hasFile('tour_video')) {
            $videoPaths = [];
            foreach ($request->file('tour_video') as $video) {
                $videoPaths[] = asset('storage/' . $video->store('kosts/videos', 'public'));
            }
            $categorizedImages['video_tour'] = $videoPaths;
        }

        $allImages = array_values(array_merge(
            $categorizedImages['cover'],
            $categorizedImages['room'],
            $categorizedImages['bathroom'],
            $categorizedImages['facility']
        ));

        $facilitiesArray = array_filter(array_map('trim', explode(',', $request->facilities ?? 'WiFi, AC')));

        Room::create([
            'kost_id' => $kost->id,
            'room_name' => $request->room_name,
            'price_per_month' => $request->price_per_month,
            'total_rooms' => $request->total_rooms,
            'available_rooms' => $request->total_rooms,
            'facilities' => $facilitiesArray,
            'images' => $allImages,
            'categorized_images' => $categorizedImages,
        ]);

        return redirect('/owner/kosts')->with('success', 'Properti kost berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $kost = Kost::with('rooms')->where('owner_id', Auth::id())->findOrFail($id);
        $limits = Auth::user()->getPackageLimits();

        if ((int) $request->total_rooms > $limits['max_rooms_per_kost']) {
            return back()->withInput()->with(
                'error',
                "Paket {$limits['name']} membatasi maksimal {$limits['max_rooms_per_kost']} kamar per properti."
            );
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:putra,putri,campur'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'room_name' => ['required', 'string', 'max:255'],
            'price_per_month' => ['required', 'numeric', 'min:100000'],
            'total_rooms' => ['required', 'integer', 'min:1'],
            'facilities' => ['nullable', 'string'],
            'nearby_campus' => ['nullable', 'string', 'max:255'],
            'image_cover' => ['nullable', 'array'],
            'image_cover.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_room' => ['nullable', 'array'],
            'image_room.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_bathroom' => ['nullable', 'array'],
            'image_bathroom.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_facility' => ['nullable', 'array'],
            'image_facility.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tour_video'   => ['nullable', 'array'],
            'tour_video.*' => ['mimetypes:video/mp4,video/quicktime,video/webm', 'max:20480'],
        ]);

        $mapRule = function ($text, $defaultType = 'info') {
            $lower = strtolower($text);
            $type = $defaultType;
            if (str_contains($lower, 'dilarang') || str_contains($lower, 'tidak boleh')) {
                $type = 'deny';
            } elseif (str_contains($lower, 'jam malam') || str_contains($lower, 'biaya tambahan')) {
                $type = 'warn';
            } elseif (str_contains($lower, 'akses 24 jam')) {
                $type = 'allow';
            }
            return ['type' => $type, 'text' => $text];
        };

        $rulesData = [
            'special_note' => $request->rule_note,
            'electricity'  => $request->input('electricity', 'token'),
            'umum'         => array_map(fn($r) => $mapRule($r, 'info'), $request->input('rules_umum', [])),
            'tamu'         => array_map(fn($r) => $mapRule($r, 'warn'), $request->input('rules_tamu', [])),
            'penghuni'     => array_map(fn($r) => $mapRule($r, 'info'), $request->input('rules_penghuni', [])),
        ];

        $kost->update([
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description,
            'address' => $request->address,
            'city' => $request->city,
            'nearby_campus' => $request->nearby_campus,
            'rules' => $rulesData,
        ]);

       $mainRoom = $kost->rooms->first();
        if ($mainRoom) {
            $facilitiesArray = array_filter(array_map('trim', explode(',', $request->facilities ?? 'WiFi, AC')));
            $removedMedia = $request->input('removed_media', []);

            $existingCat = is_array($mainRoom->categorized_images) ? $mainRoom->categorized_images : [];
            $existingImgs = is_array($mainRoom->images) ? $mainRoom->images : [];

            $storeMultiple = function (string $inputName, $existing, string $fallback) use ($request, $removedMedia) {
                $existingList = is_array($existing) ? $existing : (!empty($existing) ? [$existing] : []);

                // Buang foto lama yang diklik silang (×)
                $kept = array_values(array_filter(
                    $existingList,
                    fn($url) => !in_array($url, $removedMedia, true)
                ));

                // Jika ada file baru yang diunggah, gabungkan dengan yang tersisa
                if ($request->hasFile($inputName)) {
                    foreach ($request->file($inputName) as $file) {
                        $kept[] = asset('storage/' . $file->store('kosts', 'public'));
                    }
                }

                return count($kept) > 0 ? $kept : [$fallback];
            };

            $categorizedImages = [
                'cover'    => $storeMultiple('image_cover', $existingCat['cover'] ?? ($existingImgs[0] ?? null), 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=800&q=80'),
                'room'     => $storeMultiple('image_room', $existingCat['room'] ?? ($existingImgs[1] ?? null), 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80'),
                'bathroom' => $storeMultiple('image_bathroom', $existingCat['bathroom'] ?? ($existingImgs[2] ?? null), 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=800&q=80'),
                'facility' => $storeMultiple('image_facility', $existingCat['facility'] ?? ($existingImgs[3] ?? null), 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&w=800&q=80'),
            ];

            // Video Tour: buang yang dihapus + gabungkan yang baru
            $existingVideos = !empty($existingCat['video_tour'])
                ? (is_array($existingCat['video_tour']) ? $existingCat['video_tour'] : [$existingCat['video_tour']])
                : [];
            $keptVideos = array_values(array_filter(
                $existingVideos,
                fn($url) => !in_array($url, $removedMedia, true)
            ));

            if ($request->hasFile('tour_video')) {
                foreach ($request->file('tour_video') as $video) {
                    $keptVideos[] = asset('storage/' . $video->store('kosts/videos', 'public'));
                }
            }

            if (count($keptVideos) > 0) {
                $categorizedImages['video_tour'] = $keptVideos;
            }

            // Hapus file fisik dari storage
            foreach ($removedMedia as $path) {
                $urlPath = parse_url($path, PHP_URL_PATH) ?? '';
                if (str_contains($urlPath, '/storage/')) {
                    $relative = \Illuminate\Support\Str::after($urlPath, '/storage/');
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($relative);
                }
            }

            $allImages = array_values(array_merge(
                $categorizedImages['cover'],
                $categorizedImages['room'],
                $categorizedImages['bathroom'],
                $categorizedImages['facility']
            ));

            $diff = $request->total_rooms - $mainRoom->total_rooms;
            $newAvailable = max(0, $mainRoom->available_rooms + $diff);

            $mainRoom->update([
                'room_name' => $request->room_name,
                'price_per_month' => $request->price_per_month,
                'total_rooms' => $request->total_rooms,
                'available_rooms' => $newAvailable,
                'facilities' => $facilitiesArray,
                'images' => $allImages,
                'categorized_images' => $categorizedImages,
            ]);
        }

        return redirect('/owner/kosts')->with('success', 'Data properti kost berhasil diperbarui!');
    }

    public function edit($id)
    {
        $kost = Kost::with('rooms')->where('owner_id', Auth::id())->findOrFail($id);
        $mainRoom = $kost->rooms->first();

        return view('pages.dashboards.owner.kosts.edit', compact('kost', 'mainRoom'));
    }



    public function destroy($id)
    {
        $kost = Kost::where('owner_id', Auth::id())->findOrFail($id);
        $kost->delete();

        return redirect('/owner/kosts')->with('success', 'Properti kost berhasil dihapus.');
    }
}