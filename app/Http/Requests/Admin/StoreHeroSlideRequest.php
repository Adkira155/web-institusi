<?php

namespace App\Http\Requests\Admin;

use App\Models\HeroSlide;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreHeroSlideRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', HeroSlide::class) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_link' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul slide wajib diisi.',
            'title.string' => 'Judul slide harus berupa teks.',
            'title.max' => 'Judul slide maksimal 255 karakter.',
            'subtitle.string' => 'Subjudul harus berupa teks.',
            'subtitle.max' => 'Subjudul maksimal 255 karakter.',
            'button_text.string' => 'Teks tombol harus berupa teks.',
            'button_text.max' => 'Teks tombol maksimal 100 karakter.',
            'button_link.string' => 'Tautan tombol harus berupa teks.',
            'button_link.max' => 'Tautan tombol maksimal 255 karakter.',
            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
            'sort_order.min' => 'Urutan tampil minimal 0.',
            'is_active.required' => 'Status aktif wajib dipilih.',
            'is_active.boolean' => 'Status aktif tidak valid.',
            'image.required' => 'Gambar slide wajib diunggah.',
            'image.image' => 'Gambar slide harus berupa gambar.',
            'image.mimes' => 'Gambar slide harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Gambar slide maksimal 2 MB.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul slide',
            'subtitle' => 'subjudul',
            'button_text' => 'teks tombol',
            'button_link' => 'tautan tombol',
            'sort_order' => 'urutan tampil',
            'is_active' => 'status aktif',
            'image' => 'gambar slide',
        ];
    }
}
