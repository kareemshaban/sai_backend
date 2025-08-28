<?php

namespace App\Http\Requests\Api;

use App\Exceptions\ApiValidationException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class CouponRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'market_id' => 'nullable|numeric|exists:markets,id',
            'code' => 'required',
        ];
    }

    public function messages(): array {

        return [

        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw (new ApiValidationException($this->validator));
    }
}
