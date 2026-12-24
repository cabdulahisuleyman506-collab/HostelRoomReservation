<?php
declare(strict_types=1);

final class RoomUpload
{
    public static function store(array $file): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !isset($file['tmp_name'], $file['size']) || !is_string($file['tmp_name']) || !is_uploaded_file($file['tmp_name']) || (int)$file['size'] < 1 || (int)$file['size'] > 1000000 || filesize($file['tmp_name']) > 1000000) {
            throw new InvalidArgumentException('Choose a JPEG or PNG image no larger than 1 MB.');
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $size = @getimagesize($file['tmp_name']);
        $allowed = ['image/jpeg'=>['jpg', IMAGETYPE_JPEG], 'image/png'=>['png', IMAGETYPE_PNG]];
        if (!isset($allowed[$mime]) || !$size || $size[2] !== $allowed[$mime][1] || $size[0] < 1 || $size[1] < 1 || $size[0] * $size[1] > 20000000) {
            throw new InvalidArgumentException('Choose a valid JPEG or PNG image.');
        }
        if (!function_exists('imagecreatefromstring')) throw new RuntimeException('Image processing unavailable.');
        $decoded = @imagecreatefromstring((string) file_get_contents($file['tmp_name']));
        if ($decoded === false) throw new InvalidArgumentException('Choose a valid JPEG or PNG image.');
        $dir = PROJECT_ROOT . '/storage/uploads';
        if ((!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) || !is_writable($dir)) { imagedestroy($decoded); throw new RuntimeException('Upload storage unavailable.'); }
        $name = bin2hex(random_bytes(24)) . '.' . $allowed[$mime][0];
        $destination = $dir . '/' . $name;
        $written = $mime === 'image/jpeg' ? @imagejpeg($decoded, $destination, 85) : @imagepng($decoded, $destination, 6);
        imagedestroy($decoded);
        if (!$written || !is_file($destination)) { @unlink($destination); throw new RuntimeException('Upload could not be saved.'); }
        if (filesize($destination) > 1000000) { @unlink($destination); throw new InvalidArgumentException('The processed image exceeds 1 MB.'); }
        return '/photo.php?file=' . $name;
    }
}
