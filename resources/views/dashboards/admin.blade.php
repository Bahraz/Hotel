@php
$section = request('section', 'user-list');
$user_id = request('user_id');
@endphp

@extends('layouts.app')

@section('content')

@if ($section === 'user-list')
    @section('title', 'Hotel App – Użytkownicy – panel  administratora')
    @include('components.admin-user-list')

@elseif ($section === 'user-edit')
    @section('title', 'Hotel App – Edycja użytkownika – panel administratora')
        @include('components.admin-user-edit', [
        'user_id' => $user_id
    ])

@endif
@endsection
