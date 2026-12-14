<?php

namespace App\Http\Requests\Admin;

use App\Models\Agenda;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAgendaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('agenda')) ?? false;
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
            'description' => ['required', 'string'],
            'event_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:event_date'],
            'location' => ['required', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul agenda wajib diisi.',
            'title.string' => 'Judul agenda harus berupa teks.',
            'title.max' => 'Judul agenda maksimal 255 karakter.',
            'description.required' => 'Deskripsi agenda wajib diisi.',
            'description.string' => 'Deskripsi agenda harus berupa teks.',
            'event_date.required' => 'Tanggal kegiatan wajib diisi.',
            'event_date.date' => 'Tanggal kegiatan tidak valid.',
            'end_date.date' => 'Tanggal berakhir tidak valid.',
            'end_date.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal kegiatan.',
            'location.required' => 'Lokasi kegiatan wajib diisi.',
            'location.string' => 'Lokasi kegiatan harus berupa teks.',
            'location.max' => 'Lokasi kegiatan maksimal 255 karakter.',
            'is_active.required' => 'Status aktif wajib dipilih.',
            'is_active.boolean' => 'Status aktif tidak valid.',
            'image.image' => 'Gambar agenda harus berupa gambar.',
            'image.mimes' => 'Gambar agenda harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Gambar agenda maksimal 2 MB.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul agenda',
            'description' => 'deskripsi agenda',
            'event_date' => 'tanggal kegiatan',
            'end_date' => 'tanggal berakhir',
            'location' => 'lokasi kegiatan',
            'is_active' => 'status aktif',
            'image' => 'gambar agenda',
        ];
    }
}
