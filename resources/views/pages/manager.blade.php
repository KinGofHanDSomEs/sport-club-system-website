@extends('layouts.app')

@section('title', 'Панель менеджера - Спортивный клуб')
@section('content_api_url', '/api/content/manager')

@section('script')
    @vite(['resources/js/pages/panel.js'])
@endsection
