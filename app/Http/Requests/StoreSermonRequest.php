<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSermonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $imageRule = $this->isMethod('post')
            ? 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
            : 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';

        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'speaker' => 'required|string|max:255',
            'sermon_date' => 'required|date',
            'youtube_url' => 'required|url',
            'image_cover' => $imageRule,
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The sermon title is required.',
            'description.required' => 'The sermon description is required.',
            'speaker.required' => 'The speaker name is required.',
            'sermon_date.required' => 'The sermon date is required.',
            'sermon_date.date' => 'Please provide a valid date.',
            'youtube_url.required' => 'The YouTube URL is required.',
            'youtube_url.url' => 'Please provide a valid YouTube URL.',
            'image_cover.required' => 'A cover image is required.',
            'image_cover.image' => 'The cover image must be an image file.',
            'image_cover.mimes' => 'The cover image must be a JPEG, PNG, JPG, or GIF file.',
            'image_cover.max' => 'The cover image must not exceed 2MB.',
        ];
    }
}
