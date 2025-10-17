<?php

namespace App\Http\Api\Requests\Bookings;

use App\Helpers\StringHelper;
use App\Modules\Bookings\BookingsModule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property string $tour_name
 * @property string $hunter_name
 * @property int $guide_id
 * @property string $date
 * @property int $participants_count
 */
class CreateFormRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'tour_name' => ['required', 'string', 'max:255'],
            'hunter_name' => ['required', 'string', 'max:255'],
            'guide_id' => ['required', 'integer', 'exists:guides,id'],
            'date' => ['required', 'date'],
            'participants_count' => ['required', 'integer', 'min:1', 'max:' . BookingsModule::MAX_PARTICIPANTS_COUNT],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'tour_name' => StringHelper::clean($this->tour_name),
            'hunter_name' => StringHelper::clean($this->hunter_name),
        ]);
    }

    public function attributes(): array
    {
        return [
            'tour_name' => 'Название тура',
            'hunter_name' => 'Имя охотника',
            'guide_id' => 'ID гида',
            'date' => 'Дата тура',
            'participants_count' => 'Количество участников',
        ];
    }
}
