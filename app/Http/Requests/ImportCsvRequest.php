<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ImportCsvRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'], 
        ];
    }
    public function messages(): array
    {
        return [
            'csv_file.required' => 'Wybierz plik CSV przed kliknięciem przycisku importu.',
            'csv_file.mimes' => 'Obsługiwane są wyłącznie pliki z rozszerzeniem .csv lub .txt.',
            'csv_file.max' => 'Plik jest za duży — maksymalny rozmiar to 5 MB.',
        ];
    }
}
