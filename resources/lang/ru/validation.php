<?php

return [
    'positiveNumber' => 'Значение поля <b>:attribute</b> должно быть больше нуля',
    'notNegativeNumber' => 'Поле <b>:attribute</b> не должно быть отрицательным числом',

    'in' => 'Поле <b>:attribute</b>. Допустимые значения: :values',
    'email' => 'Поле <b>:attribute</b> должно быть валидным Email',
    'string' => 'Поле <b>:attribute</b> должно быть строкой',
    'integer' => 'Поле <b>:attribute</b> должно быть целым числом',
    'required' => 'Поле <b>:attribute</b> обязательно для заполнения',
    'digits' => 'Поле <b>:attribute</b> должно содержать :digits цифр',
    'date' => 'Поле <b>:attribute</b> должно быть датой',
    'after' => '<b>:attribute</b> должна быть не ранее, чем сегодня',
    'uuid' => 'Поле <b>:attribute</b> должно валидным UUID',

    'min' => [
        'numeric' => 'Мин значение поля <b>:attribute</b>: :min',
    ],
    'max' => [
        'numeric' => 'Макс значение поля <b>:attribute</b>: :max',
    ],
];
