<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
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
            'full_name'=>'required|string|min:2|max:100',
            'email'=>'required|email',
            'phone'=>'required|string',
            'address' => 'required|string',
            'bio' => 'required|string',
            'profile_image' => 'image|mimes:jpg,jpeg,png|max:2048',
            'hobbies' => 'required',
            'date_of_birth' => 'required|date',
        ];

         if ($request->isMethod('post')) {
                $rules['profile_image'] = 'required|' . $rules['profile_image'];
            }
    }
}
