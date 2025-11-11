<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MorphDataRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Input sanitize
     */
    protected function prepareForValidation(): void
    {
        // Hapus spasi berlebih di awal/akhir nama.
        // $this->merge([
        //     'body' => trim($this->body),
        // ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:5',
            'body' => 'required|string|max:10'
        ];
    }
}
