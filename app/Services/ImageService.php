<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    public function compressImage(UploadedFile $image, int $maxWidth = 1024, int $quality = 80): UploadedFile
    {
        $imagePath = $image->getRealPath();
        $mimeType = $image->getMimeType();

        if (! in_array($mimeType, ['image/jpeg', 'image/png'])) {
            return $image;
        }

        $imageInfo = @getimagesize($imagePath);

        if ($imageInfo === false) {
            return $image;
        }

        [$originalWidth, $originalHeight] = $imageInfo;

        if ($originalWidth <= $maxWidth) {
            return $image;
        }

        $ratio = $maxWidth / $originalWidth;
        $newWidth = $maxWidth;
        $newHeight = (int) ($originalHeight * $ratio);

        $sourceImage = match ($mimeType) {
            'image/jpeg' => imagecreatefromjpeg($imagePath),
            'image/png' => imagecreatefrompng($imagePath),
            default => null,
        };

        if ($sourceImage === null) {
            return $image;
        }

        $newImage = imagecreatetruecolor($newWidth, $newHeight);

        if ($mimeType === 'image/png') {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
        }

        imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);

        $tempPath = tempnam(sys_get_temp_dir(), 'smartfood_');

        match ($mimeType) {
            'image/jpeg' => imagejpeg($newImage, $tempPath, $quality),
            'image/png' => imagepng($newImage, $tempPath, (int) (($quality / 100) * 9)),
        };

        imagedestroy($sourceImage);
        imagedestroy($newImage);

        $extension = $mimeType === 'image/jpeg' ? 'jpg' : 'png';

        return new UploadedFile($tempPath, 'compressed_'.uniqid().'.'.$extension, $mimeType, null, true);
    }

    public function storeFoodImage(UploadedFile $image, int $userId): string
    {
        $compressed = $this->compressImage($image);

        return $compressed->store("food-photos/{$userId}", 'public');
    }

    public function storeAvatar(UploadedFile $image, int $userId): string
    {
        $compressed = $this->compressImage($image, 512, 85);

        return $compressed->store("avatars/{$userId}", 'public');
    }

    public function deleteImage(string $path): bool
    {
        return Storage::disk('public')->delete($path);
    }
}
