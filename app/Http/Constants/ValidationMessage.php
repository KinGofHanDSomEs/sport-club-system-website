<?php

namespace App\Http\Constants;

class ValidationMessage {
    public const string MIN_INT_MSG = 'Минимальное значение числа: :min!';
    public const string MAX_INT_MSG = 'Максимальное значение числа: :max!';
    public const string MIN_STR_MSG = 'Минимальная длина строки :min символов!';
    public const string MAX_STR_MSG = 'Максимальная длина строки :max символов!';
    public const string MIN_ARR_LEN_MSG = 'Элементов в списке должно быть не меньше :min значений!';
    public const string MAX_ARR_LEN_MSG = 'Элементов в списке не должно превышать :max значений!';



    public static function baseMessages(): array
    {
        return [
            'required' => 'Заполните поле!',
            'integer' => 'Значение должно быть числом!',
            'decimal' => 'Значение должно быть вещественным числом!',
            'string' => 'Значение должно быть строкой!',
            'file' => 'Значение должно быть файлом!',
            'image' => 'Значение должно быть фотографией!',
            'array' => 'Значение должно быть списком!',
            'email' => 'Значение должно быть почтой!',
            'date' => 'Значение должно быть датой!',
            'mimes' => 'Допускаются форматы: :values.',
        ];
    }

}
