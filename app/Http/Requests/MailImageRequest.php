<?php

namespace App\Http\Requests;

use App\Models\MailImage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MailImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $placeholderList = MailImage::placeholderList();
        
        $imageRule = $this->isMethod('POST') 
            ? ['required', 'file', 'extensions:jpg,jpeg,png'] 
            : ['nullable', 'file', 'extensions:jpg,jpeg,png'];

        return [
            'title' => ['required', 'string', 'max:255'],
            'image_path' => $imageRule,

            'content_placeholder' => ['required', 'array'],
            'content_placeholder.*' => ['required', Rule::in(array_keys($placeholderList))],
            'content_x' => ['required', 'array'],
            'content_x.*' => ['required', 'integer'],
            'content_y' => ['required', 'array'],
            'content_y.*' => ['required', 'integer'],

            'published_at' => ['nullable', 'date'],
        ];
    }

    public function validated($key = null, $default = null): array
    {
        $input = parent::validated($key, $default);

        $input['contents'] = array_map(
            fn ($placeholder, $x, $y) => ['placeholder' => $placeholder, 'x' => $x, 'y' => $y],
            $input['content_placeholder'],
            $input['content_x'],
            $input['content_y'],
        );

        return $input;
    }
}
