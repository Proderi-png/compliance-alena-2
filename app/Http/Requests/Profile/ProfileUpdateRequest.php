<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'name'             => 'required',
            'password'         => 'nullable|min:5|confirmed',
            'workstation'      => 'nullable|string|max:150',
            'department'       => 'nullable|string|max:150',
            'mobile'           => 'nullable|string|max:30',
            'signature'        => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'remove_signature' => 'nullable|in:0,1',
        ];
    }
}
