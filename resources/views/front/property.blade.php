@extends('layouts.master')
@section('title', 'Homi Home Page')
@section('content')
<x-nav-home />
    <main class="max-w-6xl mx-auto px-4 pt-32 pb-20">
        <livewire:front.property-list />
    </main>
@endsection