<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteSetting;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin') && $this->user()?->can('pengaturan.ubah') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'institution_name' => ['required', 'string', 'max:255'],
            'abbreviation' => ['nullable', 'string', 'max:32'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:255'],
            'service_hours' => ['nullable', 'string', 'max:255'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'youtube' => ['nullable', 'url', 'max:255'],
            'footer_text' => ['nullable', 'string'],
            'primary_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'institution_name.required' => 'Nama institusi wajib diisi.',
            'institution_name.string' => 'Nama institusi harus berupa teks.',
            'institution_name.max' => 'Nama institusi maksimal 255 karakter.',
            'abbreviation.string' => 'Singkatan harus berupa teks.',
            'abbreviation.max' => 'Singkatan maksimal 32 karakter.',
            'tagline.string' => 'Tagline harus berupa teks.',
            'tagline.max' => 'Tagline maksimal 255 karakter.',
            'logo.image' => 'Logo harus berupa gambar.',
            'logo.mimes' => 'Logo harus berformat JPG, JPEG, PNG, atau WEBP.',
            'logo.max' => 'Logo maksimal 2 MB.',
            'address.string' => 'Alamat harus berupa teks.',
            'address.max' => 'Alamat maksimal 255 karakter.',
            'phone.string' => 'Telepon harus berupa teks.',
            'phone.max' => 'Telepon maksimal 32 karakter.',
            'email.email' => 'Email harus berupa alamat email yang valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'service_hours.string' => 'Jam layanan harus berupa teks.',
            'service_hours.max' => 'Jam layanan maksimal 255 karakter.',
            'facebook.url' => 'Facebook harus berupa URL yang valid.',
            'facebook.max' => 'Facebook maksimal 255 karakter.',
            'instagram.url' => 'Instagram harus berupa URL yang valid.',
            'instagram.max' => 'Instagram maksimal 255 karakter.',
            'youtube.url' => 'YouTube harus berupa URL yang valid.',
            'youtube.max' => 'YouTube maksimal 255 karakter.',
            'footer_text.string' => 'Teks footer harus berupa teks.',
            'primary_color.string' => 'Warna utama harus berupa teks.',
            'primary_color.regex' => 'Warna utama harus berformat hex (#RRGGBB).',
            'accent_color.string' => 'Warna aksen harus berupa teks.',
            'accent_color.regex' => 'Warna aksen harus berformat hex (#RRGGBB).',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'institution_name' => 'nama institusi',
            'abbreviation' => 'singkatan',
            'tagline' => 'tagline',
            'logo' => 'logo',
            'address' => 'alamat',
            'phone' => 'telepon',
            'email' => 'email',
            'service_hours' => 'jam layanan',
            'facebook' => 'Facebook',
            'instagram' => 'Instagram',
            'youtube' => 'YouTube',
            'footer_text' => 'teks footer',
            'primary_color' => 'warna utama',
            'accent_color' => 'warna aksen',
        ];
    }
}
