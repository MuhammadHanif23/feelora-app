@extends('layouts.app')
@section('title', 'Obrolan')
@section('bare', '1')

@section('content')
    @include('partials.chat-workspace', ['mode' => 'counselor', 'counselors' => collect()])
@endsection
