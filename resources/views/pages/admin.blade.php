@extends('layouts.app')

@section('title', 'Панель администратора - Спортивный клуб')
@section('content_api_url', '/api/content/admin')

@section('script')
    @vite(['resources/js/pages/panel.js'])
@endsection
