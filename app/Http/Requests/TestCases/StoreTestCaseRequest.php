<?php

namespace App\Http\Requests\TestCases;

use App\Enum\TestCaseStatus;

use App\Http\Requests\FormRequest;

class StoreTestCaseRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'module_id' => ['required', 'exists:modules,id'],
            'name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'enviroment' => ['required', 'string', 'max:255'],
        ];
    }
}
