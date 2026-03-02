<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlayerRequest extends FormRequest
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
            'name' => 'required|min:3|max:30',
            'twitter' => 'nullable|max:100',
            'instagram' => 'nullable|max:100',
            'twitch' => 'nullable|max:100',
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',

        ];
    }


    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no puede superar los 30 caracteres.',

            'twitter.max' => 'El usuario de Twitter no puede superar los 100 caracteres.',

            'instagram.max' => 'El usuario de Instagram no puede superar los 100 caracteres.',

            'twitch.max' => 'El usuario de Twitch no puede superar los 100 caracteres.',

            'photo.required' => 'La foto es obligatoria.',
            'photo.url' => 'La foto debe ser una URL válida.',
        ];
    }

}