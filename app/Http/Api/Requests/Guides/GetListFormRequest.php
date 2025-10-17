<?php

namespace App\Http\Api\Requests\Guides;

use App\Helpers\StringHelper;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property int|null $min_experience
 * @property string|null $search
 */
class GetListFormRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'min_experience' => ['nullable', 'integer'],
            'search' => ['nullable', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'search' => StringHelper::clean($this->search)
        ]);
    }

    public function attributes(): array
    {
        return [
            'min_experience' => 'Мин. опыт',
            'search' => 'Поиск',
        ];
    }
}
