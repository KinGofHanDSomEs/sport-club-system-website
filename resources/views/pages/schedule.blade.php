@extends('layouts.app')

@vite([
    'resources/js/pages/schedule.js'
])

@section('title', 'Расписание - Спортивный клуб')
@section('content_api_url', '/api/content/schedule')
