@extends('layouts.app')

@section('title', 'Главная - Спортивный клуб')
@section('content_api_url', '/api/content/index')

@section('script')
    @vite(['resources/js/pages/profile.js'])
@endsection
