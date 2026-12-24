<?php

declare(strict_types=1);

/** Local presentation images for the four fictional sample rooms. */
final class RoomImages
{
    public static function forRoom(string $name, ?string $storedPath): array
    {
        if (is_string($storedPath) && preg_match('~^/photo\.php\?file=([a-f0-9]{48}\.(?:jpg|png))$~D', $storedPath, $match) && is_file(PROJECT_ROOT . '/storage/uploads/' . $match[1])) {
            $original = self::forRoom($name, null);
            return ['path'=>$storedPath, 'alt'=>$name . ' interior', 'gallery'=>$original['gallery']];
        }
        $photos = [
            'Private Double' => ['private-double', 'Bright private double room with a queen bed and oak furnishings', ['bed-detail', 'window-seat']],
            'Social Dorm' => ['social-dorm', 'Shared dorm with oak bunk beds and teal privacy curtains', ['lockers', 'window-seat']],
            'Solo Single' => ['solo-single', 'Single room with a bed, writing desk and sunlit window', ['bed-detail', 'window-seat']],
            'Twin Studio' => ['twin-studio', 'Twin room with two single beds and warm oak furnishings', ['bed-detail', 'window-seat']],
        ];
        $details = [
            'bed-detail' => ['Close view of bed linen, a teal blanket and an oak bedside table', 'Bedding detail'],
            'window-seat' => ['Window-side reading corner with ivory cushions', 'A quiet corner'],
            'lockers' => ['Wooden guest lockers beside an oak bunk bed', 'Guest lockers'],
        ];
        if (isset($photos[$name])) {
            [$file, $alt, $detailNames] = $photos[$name];
            $path = '/assets/images/rooms/' . $file . '.webp';
            if (is_file(PROJECT_ROOT . '/public' . $path)) {
                $gallery = [];
                foreach ($detailNames as $detail) {
                    $detailPath = '/assets/images/details/' . $detail . '.webp';
                    if (is_file(PROJECT_ROOT . '/public' . $detailPath)) {
                        $gallery[] = ['path' => $detailPath, 'alt' => $details[$detail][0], 'caption' => $details[$detail][1]];
                    }
                }
                return ['path' => $path, 'alt' => $alt, 'gallery' => $gallery];
            }
        }
        $path = (string) $storedPath;
        if (preg_match('~^/assets/images/(?:rooms/|amenities/|details/)?[A-Za-z0-9_-]+\.(?:webp|png|jpe?g)$~iD', $path) && is_file(PROJECT_ROOT . '/public' . $path)) {
            return ['path' => $path, 'alt' => $name . ' interior', 'gallery' => []];
        }
        return ['path' => '/assets/images/amenities/lounge.webp', 'alt' => 'Shared lounge; room image unavailable', 'gallery' => []];
    }
}
