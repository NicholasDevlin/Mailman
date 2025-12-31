<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailImage extends Model
{
    /**
     * Placeholder
     */

    const PLACEHOLDER_USER_NAME = '#NAME';

    const PLACEHOLDER_USER_EMAIL = '#EMAIL';

    const PLACEHOLDER_USER_POINT = '#POINT';

    /**
     * Uploaded Image Path
     */

    const UPLOADED_IMAGE_PATH = 'mail_image_path';

    protected $fillable = [
        'title',
        'image_path',
        'contents',
        'publish_date',
    ];

    protected $casts = [
        'contents' => 'array',
        'publish_date' => 'date',
    ];

    public static function placeholderList(): array
    {
        return [
            self::PLACEHOLDER_USER_NAME => self::PLACEHOLDER_USER_NAME,
            self::PLACEHOLDER_USER_EMAIL => self::PLACEHOLDER_USER_EMAIL,
            self::PLACEHOLDER_USER_POINT => self::PLACEHOLDER_USER_POINT,
        ];
    }
}
