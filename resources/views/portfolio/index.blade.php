@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-16">
    <div class="text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
            Hi, I'm <span class="gradient-text">{{ $user->name ?? 'Safa Novitasari' }}</span>
        </h1>
        <p class="text-xl text-gray-600 mb-8">{{ $user->short_bio ?? 'Web Developer' }}</p>
        <a href="{{ route('contact') }}" class="gradient-bg text-white px-8 py-3 rounded-full hover:opacity-90 transition">
            Contact Me
        </a>
    </div>
</div>
@endsection