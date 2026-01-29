<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
            'name'=>'required|min:2|max:50',
            'email'=>['required', 'min:15', 'max:100', 'email'],
            'subject'=>['required', 'min:15', 'max:100'],
            'message'=>['required', 'min:15', 'max:100']
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Поле должно быть заполнено',
            'name.min' => 'Минимальное количество строк 2',
            'email.email' => "Нужна почта братка",
            'subject.required' => "Сажукт тоже нужен",
            'message.required' => "ало где текст"
        ];
    }
}
