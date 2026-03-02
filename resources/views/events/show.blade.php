@extends('layout.layout')

@section('title', '{{ $event->name }}')

@section('content')
    <h1>{{ $event->name }}</h1>
    <p>Descripción: {{ $event->description }}</p>
    <p>Localización: {{ $event->location }}</p>
    <p>Mapa: {{ $event->map }}</p>
    <p>Fecha: {{ $event->date }}</p>
    <p>Hora: {{ $event->hour }}</p>
    <p>Tipo de evento: {{ $event->type }}</p>
    <p>Tags: {{ $event->tags }}</p>
    <p>Visible: {{ $event->visible ? 'Si' : 'No'}}</p>

@endsection