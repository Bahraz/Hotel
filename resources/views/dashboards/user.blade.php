@php
// $section = request('section', 'profile');
$section = request('section', 'reservations');
@endphp {{-- TODO: Usunąć po dodaniu kontrolera widoków, który przekaże sekcję --}}

@extends('layouts.app')

@section('content')

    @if ($section === 'profile')
        @section('title', 'Hotel App - Mój profil')
        @include('components.user-profile')

    @elseif ($section === 'reservations')
        @section('title', 'Hotel App - Moje rezerwacje')
        @include('components.user-reservations')

    @endif

@endsection
