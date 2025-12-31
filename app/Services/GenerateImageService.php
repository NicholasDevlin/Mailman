<?php

namespace App\Services;

use App\Models\User;
use App\Models\MailImage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\File;

class GenerateImageService
{
    const UPLOADED_GENERATED_IMAGE_PATH = 'generated_images';

    public static function generateUserImage(User $user, MailImage $mailImage)
    {
        $imagePath = storage_path('app/public/' . MailImage::UPLOADED_IMAGE_PATH . '/' . $mailImage->image_path);
        $manager = new ImageManager(new Driver());

        $image = $manager->read($imagePath);

        $image->scaleDown(height: 500);

        foreach ($mailImage->contents as $content) {
            $text = null;

            if ($content['placeholder'] === MailImage::PLACEHOLDER_USER_NAME) {
                $text = $user->name;
            } elseif ($content['placeholder'] === MailImage::PLACEHOLDER_USER_EMAIL) {
                $text = $user->email;
            } elseif ($content['placeholder'] === MailImage::PLACEHOLDER_USER_POINT) {
                $text = (string) rand(0, 1000);
            }

            if ($text !== null) {
                $image->text($text, $content['x'], $content['y'], function ($font) {
                    $font->file(public_path('fonts/LexendMega-VariableFont_wght.ttf'));
                    $font->size(12);
                    $font->color('000000');
                });
            }
        }

        $filename = self::UPLOADED_GENERATED_IMAGE_PATH . '/' . $user->id . '_custom.jpg';
        $savePath = storage_path('app/public/' . $filename);
        $directory = dirname($savePath);
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $image->toJpeg()->save($savePath);

        return $filename;
    }
}
