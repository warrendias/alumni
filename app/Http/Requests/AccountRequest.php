<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccountRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $id = $this->input('id');
        return [
            'email'             => 'required|email|unique:users,email,'.(($id) ? $id : null).',id',
            'year_graduated'    => 'required_if:role,Student',
            'Gender'            => 'required',
            'birthdate'         => 'required_if:role,Student',
            'password'          => 'sometimes|nullable|min:8|confirmed'
        ];
    }
}
