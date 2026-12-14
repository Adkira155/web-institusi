<?php

namespace App\Http\Requests\Admin;

use App\Models\LeaderMessage;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLeaderMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('sambutan.ubah') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama pimpinan wajib diisi.',
            'name.string' => 'Nama pimpinan harus berupa teks.',
            'name.max' => 'Nama pimpinan maksimal 255 karakter.',
            'position.required' => 'Jabatan wajib diisi.',
            'position.string' => 'Jabatan harus berupa teks.',
            'position.max' => 'Jabatan maksimal 255 karakter.',
            'content.required' => 'Isi sambutan wajib diisi.',
            'content.string' => 'Isi sambutan harus berupa teks.',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Foto maksimal 2 MB.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama pimpinan',
            'position' => 'jabatan',
            'content' => 'isi sambutan',
            'photo' => 'foto',
        ];
    }
}
