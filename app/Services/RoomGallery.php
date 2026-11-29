<?php

namespace App\Services;

use App\Models\Room;

final class RoomGallery
{
    private const PHOTO_SETS = [
        '101' => '01',
        '102' => '05',
        '103' => '04',
        '104' => '10',
        '105' => '02',
        '106' => '09',
        '107' => '03',
        '108' => '11',
        '109' => '07',
        '110' => '08',
        '111' => '06',
    ];

    public static function photos(Room $room): array
    {
        $photos = [];

        foreach ($room->images as $image) {
            $path = ltrim(trim((string) $image->image_path), '/');

            if ($path === '') {
                continue;
            }

            if (!str_starts_with($path, 'storage/')) {
                $path = 'storage/' . $path;
            }

            if (is_file(public_path($path))) {
                $photos[] = asset($path);
            }
        }

        $photoSet = self::PHOTO_SETS[(string) $room->number] ?? null;

        if ($photoSet !== null) {
            foreach (['01', '02', '03'] as $view) {
                $path = "mclovin/rooms/room-{$photoSet}/room-{$photoSet}-view-{$view}.jpg";

                if (is_file(public_path($path))) {
                    $photos[] = asset($path);
                }
            }
        }

        return array_slice(array_values(array_unique($photos)), 0, 3);
    }
}
