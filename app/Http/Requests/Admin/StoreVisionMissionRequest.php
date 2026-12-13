<?php

namespace App\Http\Requests\Admin;

use App\Models\VisionMission;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVisionMissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', VisionMission::class) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'string', 'in:visi,misi,tujuan'],
            'content' => ['required', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Tipe wajib dipilih.',
            'type.string' => 'Tipe harus berupa teks.',
            'type.in' => 'Tipe yang dipilih tidak valid.',
            'content.required' => 'Isi konten wajib diisi.',
            'content.string' => 'Isi konten harus berupa teks.',
            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
            'sort_order.min' => 'Urutan tampil minimal 0.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'type' => 'tipe',
            'content' => 'isi konten',
            'sort_order' => 'urutan tampil',
        ];
    }
}
