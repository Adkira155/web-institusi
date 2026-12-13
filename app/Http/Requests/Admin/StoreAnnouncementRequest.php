<?php

namespace App\Http\Requests\Admin;

use App\Models\Announcement;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAnnouncementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Announcement::class) ?? false;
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
            'content' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ];

        if ($this->canPublish()) {
            $rules['status'] = ['required', 'string', Rule::in(['draft', 'published'])];
            $rules['published_at'] = ['nullable', 'date'];
            $rules['expires_at'] = [
                'nullable',
                'date',
                Rule::when($this->filled('published_at'), ['after_or_equal:published_at']),
            ];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'title.string' => 'Judul pengumuman harus berupa teks.',
            'title.max' => 'Judul pengumuman maksimal 255 karakter.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'content.string' => 'Isi pengumuman harus berupa teks.',
            'attachment.file' => 'Lampiran harus berupa berkas yang valid.',
            'attachment.mimes' => 'Lampiran harus berformat PDF, DOC, atau DOCX.',
            'attachment.max' => 'Ukuran lampiran maksimal 5 MB.',
            'status.required' => 'Status pengumuman wajib dipilih.',
            'status.in' => 'Status pengumuman yang dipilih tidak valid.',
            'published_at.date' => 'Tanggal terbit tidak valid.',
            'expires_at.date' => 'Tanggal berakhir tidak valid.',
            'expires_at.after_or_equal' => 'Tanggal berakhir harus sama dengan atau setelah tanggal terbit.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul pengumuman',
            'content' => 'isi pengumuman',
            'attachment' => 'lampiran',
            'status' => 'status pengumuman',
            'published_at' => 'tanggal terbit',
            'expires_at' => 'tanggal berakhir',
        ];
    }

    private function canPublish(): bool
    {
        return $this->user()?->can('pengumuman.terbitkan') ?? false;
    }
}
