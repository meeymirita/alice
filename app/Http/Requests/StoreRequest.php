<?php

namespace App\Http\Requests;

use App\Emun\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'status' => ['required', new (TaskStatus::class)],
        ];
    }


    public function messages(): array
    {
        return [
            'title.required' => 'Заголовок задачи обязателен',
            'title.string' => 'Заголовок должен быть текстом',
            'title.max' => 'Заголовок не может превышать 255 символов',

            'description.required' => 'Описание задачи обязательно',
            'description.string' => 'Описание должно быть текстом',
            'description.max' => 'Описание не может превышать 255 символов',

            'status.required' => 'Статус задачи обязателен',
            'status.string' => 'Статус должен быть текстом',
            'status.in' => 'Недопустимый статус. Допустимые значения: активный, неактивный',
        ];
    }
}
