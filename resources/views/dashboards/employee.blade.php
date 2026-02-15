@php
$section = request('section', 'employee-reservations');
$reservation_id = request('reservation_id');
        @endphp

@extends('layouts.app')

@section('content')


@if ($section === 'employee-reservations')
    @section('title', 'Hotel App – Rezerwacje – panel pracownika')
    @include('components.employee-reservations')

@elseif ($section === 'employee-reservation-edit')
    @section('title', 'Hotel App – Edycja rezerwacji – panel pracownika')
        @include('components.employee-reservation-edit', [
        'reservation_id' => $reservation_id
    ])

@endif
@endsection
