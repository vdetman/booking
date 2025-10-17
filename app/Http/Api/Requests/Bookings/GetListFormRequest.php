<?php

namespace App\Http\Api\Requests\Bookings;

use App\Helpers\StringHelper;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property int|null $guide_id
 * @property string|null $date_from
 * @property string|null $date_to
 * @property string|null $search
 */
class GetListFormRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'guide_id' => ['nullable', 'integer', 'exists:guides,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'search' => ['nullable', 'string', 'max:255'],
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
            'guide_id' => 'ID гида',
            'date_from' => 'Дата от',
            'date_to' => 'Дата до',
            'search' => 'Поиск',
        ];
    }
}
