<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        'username'=>[
            'required','min:3'
       ],
        'email'=>[
            'required','email',Rule::unique((new User())->getTable())->ignore($this->route()->user->id??null)
       ],
        'password'=>[
            $this->route()->user ? 'nullable':'required','confirmed','min:6'
       ],
        'admin'=>[
            'required','integer'
       ],
        ];
    }
}
