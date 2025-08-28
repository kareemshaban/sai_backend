<?php

namespace App\Http\Requests\Api;

use App\Exceptions\ApiValidationException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class AddressRequest extends FormRequest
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
            'country_id' => 'required|numeric|exists:countries,id',
            'full_name' => 'required|string',
            'phone' => 'required',
            'is_default' => 'in:0,1'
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
