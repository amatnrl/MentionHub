<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RecapExportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'periodType' => ['required', 'in:week,month'],
            'anchorDate' => ['required', 'date'],
        ];
    }

    public function periodType(): string
    {
        return $this->validated('periodType');
    }

    public function anchorDate(): string
    {
        return $this->validated('anchorDate');
    }
}
