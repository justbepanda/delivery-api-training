<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Разрешаем доступ всем, так как это вход в систему.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации.
     */
    public function rules(): array
    {
        return [
            'email'    => 'required|email',
            'password' => 'required|string',
        ];
    }

    /**
     * Кастомные сообщения об ошибках (по желанию),
     * чтобы API отвечало на понятном языке.
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Введите ваш Email адрес.',
            'email.email'    => 'Это не похоже на корректный Email.',
            'password.required' => 'Введите пароль.',
        ];
    }
}
