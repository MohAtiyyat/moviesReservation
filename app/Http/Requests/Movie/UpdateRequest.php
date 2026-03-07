<?php

namespace App\Http\Requests\Movie;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'release_date' => 'sometimes|required|date',
            'poster' => 'nullable|image|max:2048',
            'length' => 'sometimes|required|string|min:1',
            'showtimes' => 'sometimes|required|array',
            'showtimes.*' => 'date_format:H:i',
            'genres' => 'sometimes|required|array',
            'genres.*' => 'exists:genres,id',
        ];
    }
}
