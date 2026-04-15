@extends('layouts.app')

@section('title', 'Experience')

@section('content')
<div class="container mx-auto px-6 py-16">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-center text-gray-800 mb-4">Experience</h1>
        
        @if($user && $user->experiences && count($user->experiences) > 0)
        <div class="space-y-6">
            @foreach($user->experiences as $exp)
            <div class="mb-6">
                <!-- Format: Posisi dan tahun dalam satu baris -->
                <div class="flex justify-between items-baseline">
                    <h3 class="text-xl font-bold text-gray-800">{{ $exp->position_title }}</h3>
                    <span class="text-gray-500 font-medium">
                        {{ \Carbon\Carbon::parse($exp->start_date)->format('Y') }} - 
                        {{ $exp->is_current ? 'Now' : \Carbon\Carbon::parse($exp->end_date)->format('Y') }}
                    </span>
                </div>
                
                <!-- Nama organisasi/perusahaan -->
                <p class="text-gray-600">{{ $exp->organization_name }}</p>
                
                <!-- Garis pemisah (kecuali untuk item terakhir) -->
                @if(!$loop->last)
                <hr class="my-4 border-gray-200">
                @endif
            </div>
            @endforeach
        </div>
        @else
        <div class="bg-white rounded-xl shadow-lg p-12 text-center">
            <i class="fas fa-briefcase text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500">Experience data not available.</p>
            <p class="text-sm text-gray-400 mt-2">Please run: php artisan db:seed --class=PortfolioSeeder</p>
        </div>
        @endif
    </div>
</div>
@endsection