<?php

namespace App\Http\Requests\Admin;

use App\Models\News;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNewsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', News::class) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if ($this->canPublish()) {
            $rules['status'] = ['required', 'string', Rule::in(['draft', 'published'])];
            $rules['published_at'] = ['nullable', 'date'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'title.string' => 'Judul berita harus berupa teks.',
            'title.max' => 'Judul berita maksimal 255 karakter.',
            'excerpt.string' => 'Ringkasan harus berupa teks.',
            'excerpt.max' => 'Ringkasan maksimal 255 karakter.',
            'content.required' => 'Isi berita wajib diisi.',
            'content.string' => 'Isi berita harus berupa teks.',
            'cover_image.image' => 'Gambar sampul harus berupa gambar.',
            'cover_image.mimes' => 'Gambar sampul harus berformat JPG, JPEG, PNG, atau WEBP.',
            'cover_image.max' => 'Gambar sampul maksimal 2 MB.',
            'status.required' => 'Status berita wajib dipilih.',
            'status.in' => 'Status berita yang dipilih tidak valid.',
            'published_at.date' => 'Tanggal terbit tidak valid.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul berita',
            'excerpt' => 'ringkasan',
            'content' => 'isi berita',
            'cover_image' => 'gambar sampul',
            'status' => 'status berita',
            'published_at' => 'tanggal terbit',
        ];
    }

    private function canPublish(): bool
    {
        return $this->user()?->can('berita.terbitkan') ?? false;
    }
}
