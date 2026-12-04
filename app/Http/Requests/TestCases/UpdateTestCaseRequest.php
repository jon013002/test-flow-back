<?php

namespace App\Http\Requests\TestCases;

use App\Enum\TestCaseStatus;

use App\Http\Requests\FormRequest;

class UpdateTestCaseRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'module_id' => ['exists:modules,id'],
            'name' => ['string', 'max:255'],
            'date' => ['date'],
            'status' => [
                'required',
                'in:'
                    . TestCaseStatus::PASS->value . ','
                    . TestCaseStatus::FAIL->value,
            ],
            'enviroment' => ['string', 'max:255'],
        ];
    }
}
