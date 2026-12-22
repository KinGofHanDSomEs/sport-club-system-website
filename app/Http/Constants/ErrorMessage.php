<?php

namespace App\Http\Constants;

class ErrorMessage
{
    public const string INVALID_AUTH = 'Неверный логин или пароль!';
    public const string INTERNAL = 'Ошибка внутри сервера!';
    public const string UNIQUE_CONSTRAINT = 'Ошибка уникальности записи!';
    public const string SCHEDULE_ENDED = 'Тренировка уже закончена!';
    public const string BOOKING_ALREADY_CANCELLED = 'Заявка уже отменена!';


    // Not Found Messages

    public const string NOT_FOUND = 'Запись не найдена!';
    public const string USER_NOT_FOUND = 'Пользователь не найден!';
    public const string PLAN_NOT_FOUND = 'Тариф не найден!';
    public const string USER_PLAN_NOT_FOUND = 'Тариф пользователя не найден!';
    public const string ACTIVITY_NOT_FOUND = 'Занятие не найдено!';
    public const string PLAN_ACTIVITY_NOT_FOUND = 'Занятие тарифа не найдено!';
    public const string COACH_NOT_FOUND = 'Тренер не найден!';
    public const string ROOM_NOT_FOUND = 'Помещение не найдено!';
    public const string SCHEDULE_NOT_FOUND = 'Тренировка не найдена!';
    public const string BOOKING_NOT_FOUND = 'Заявка не найдена!';
}
