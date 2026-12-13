<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudyProgramRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', StudyProgram::class) ?? false;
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
            'level' => ['required', 'string', 'in:D3,D4,S1,S2,S3'],
            'description' => ['required', 'string'],
            'accreditation' => ['nullable', 'string', 'max:50'],
            'head_of_program' => ['nullable', 'string', 'max:255'],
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
            'name.required' => 'Nama program studi wajib diisi.',
            'name.string' => 'Nama program studi harus berupa teks.',
            'name.max' => 'Nama program studi maksimal 255 karakter.',
            'level.required' => 'Jenjang pendidikan wajib dipilih.',
            'level.string' => 'Jenjang pendidikan harus berupa teks.',
            'level.in' => 'Jenjang pendidikan yang dipilih tidak valid.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
            'description.string' => 'Deskripsi program studi harus berupa teks.',
            'accreditation.string' => 'Akreditasi harus berupa teks.',
            'accreditation.max' => 'Akreditasi maksimal 50 karakter.',
            'head_of_program.string' => 'Ketua program studi harus berupa teks.',
            'head_of_program.max' => 'Ketua program studi maksimal 255 karakter.',
            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
            'sort_order.min' => 'Urutan tampil minimal 0.',
            'is_active.required' => 'Status aktif wajib dipilih.',
            'is_active.boolean' => 'Status aktif tidak valid.',
            'image.required' => 'Gambar program studi wajib diunggah.',
            'image.image' => 'Gambar program studi harus berupa gambar.',
            'image.mimes' => 'Gambar program studi harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Gambar program studi maksimal 2 MB.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama program studi',
            'level' => 'jenjang pendidikan',
            'description' => 'deskripsi program studi',
            'accreditation' => 'akreditasi',
            'head_of_program' => 'ketua program studi',
            'sort_order' => 'urutan tampil',
            'is_active' => 'status aktif',
            'image' => 'gambar program studi',
        ];
    }
}
