<?php

namespace App\Helpers;

class ImageHelper
{
    /**
     * Resize image using GD library
     * 
     * @param string $source Path to source image
     * @param string $destination Path to save resized image
     * @param int $width Target width
     * @param int $height Target height
     * @return bool
     */
    public static function resize($source, $destination, $width = 200, $height = 200)
    {
        try {
            $info = getimagesize($source);
            $mime = $info['mime'];

            // Load image based on mime type
            switch ($mime) {
                case 'image/jpeg':
                    $image = imagecreatefromjpeg($source);
                    break;
                case 'image/png':
                    $image = imagecreatefrompng($source);
                    break;
                case 'image/gif':
                    $image = imagecreatefromgif($source);
                    break;
                default:
                    return false;
            }

            $orig_width = imagesx($image);
            $orig_height = imagesy($image);

            // Calculate new dimensions to maintain aspect ratio
            $aspect_ratio = $orig_width / $orig_height;
            if ($width / $height > $aspect_ratio) {
                $new_width = $height * $aspect_ratio;
                $new_height = $height;
            } else {
                $new_width = $width;
                $new_height = $width / $aspect_ratio;
            }

            // Create new image
            $new_image = imagecreatetruecolor($width, $height);
            
            // Fill with white background
            $white = imagecolorallocate($new_image, 255, 255, 255);
            imagefill($new_image, 0, 0, $white);

            // Calculate position to center the resized image
            $x = ($width - $new_width) / 2;
            $y = ($height - $new_height) / 2;

            // Preserve transparency for PNG
            if ($mime == 'image/png') {
                imagealphablending($new_image, false);
                imagesavealpha($new_image, true);
                $transparent = imagecolorallocatealpha($new_image, 255, 255, 255, 127);
                imagefill($new_image, 0, 0, $transparent);
            }

            // Copy and resize
            imagecopyresampled(
                $new_image,
                $image,
                $x, $y, 0, 0,
                $new_width, $new_height,
                $orig_width, $orig_height
            );

            // Save image
            switch ($mime) {
                case 'image/jpeg':
                    imagejpeg($new_image, $destination, 85);
                    break;
                case 'image/png':
                    imagepng($new_image, $destination);
                    break;
                case 'image/gif':
                    imagegif($new_image, $destination);
                    break;
            }

            imagedestroy($image);
            imagedestroy($new_image);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Save uploaded image with resize
     * 
     * @param object $uploadedFile Upload file object
     * @param string $directory Destination directory
     * @param int $maxWidth Max width
     * @param int $maxHeight Max height
     * @return string|null Filename if success, null if failed
     */
    public static function saveResized($uploadedFile, $directory = 'foto_profil', $maxWidth = 200, $maxHeight = 200)
    {
        try {
            // Create directory if not exists
            $path = public_path($directory);
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }

            // Generate filename
            $filename = time() . '_' . uniqid() . '.' . $uploadedFile->getClientOriginalExtension();
            $savePath = $path . '/' . $filename;

            // Move uploaded file first
            $uploadedFile->move($path, $filename);

            // Resize image
            self::resize($savePath, $savePath, $maxWidth, $maxHeight);

            return $filename;
        } catch (\Exception $e) {
            return null;
        }
    }
}
