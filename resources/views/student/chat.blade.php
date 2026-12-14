@extends('layouts.app')
@section('title', $type === 'bot' ? 'Teman AI' : 'Konselor Sebaya')
@section('bare', '1')

@section('content')
    @include('partials.chat-workspace', ['mode' => $type])
@endsection
