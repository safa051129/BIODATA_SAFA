@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-16">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-center text-gray-800 mb-8">Contact Me</h1>
        
        <div class="bg-white rounded-lg shadow-lg p-8">
            @if($publicContacts && count($publicContacts) > 0)
            <div class="space-y-4">
                @foreach($publicContacts as $contact)
                <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                    <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center mr-4">
                        @if($contact->contact_type == 'email')
                            <i class="fas fa-envelope text-white"></i>
                        @elseif($contact->contact_type == 'phone')
                            <i class="fas fa-phone text-white"></i>
                        @elseif($contact->contact_type == 'instagram')
                            <i class="fab fa-instagram text-white"></i>
                        @else
                            <i class="fas fa-link text-white"></i>
                        @endif
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm capitalize">{{ $contact->contact_type }}</p>
                        @if($contact->contact_type == 'email')
                            <a href="mailto:{{ $contact->contact_value }}" class="text-gray-800 font-semibold">{{ $contact->contact_value }}</a>
                        @elseif($contact->contact_type == 'phone')
                            <a href="tel:{{ $contact->contact_value }}" class="text-gray-800 font-semibold">{{ $contact->contact_value }}</a>
                        @else
                            <a href="https://{{ $contact->contact_value }}" target="_blank" class="text-gray-800 font-semibold">{{ $contact->contact_value }}</a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-center text-gray-500">Contact information not available. Please run seeder.</p>
            @endif
        </div>
    </div>
</div>
@endsection