@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-16">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-center text-gray-800 mb-8">About Me</h1>
        
        <div class="bg-white rounded-lg shadow-lg p-8">
            <p class="text-gray-600 leading-relaxed mb-6">
                Perkenalkan, nama saya <strong>Safa Novitasari</strong>. Saya lahir pada <strong>5 November 2009</strong>. 
                Saat ini saya merupakan siswi kelas <strong>XI PPLG 3</strong> di <strong>SMKN 4 Tasikmalaya</strong> dengan 
                jurusan Pengembangan Perangkat Lunak dan Game (PPLG).
            </p>
            
            <p class="text-gray-600 leading-relaxed">
                Saya memiliki minat yang besar dalam dunia teknologi, khususnya di bidang pemrograman serta 
                pengembangan aplikasi dan game. Saya senang mempelajari hal-hal baru dan terus berusaha 
                mengembangkan kemampuan saya agar dapat menjadi seorang developer yang andal di masa depan.
            </p>

            <div class="mt-6 pt-6 border-t">
                <div class="flex items-center">
                    <i class="fas fa-map-marker-alt text-purple-600 mr-3"></i>
                    <span>Tasikmalaya, Indonesia</span>
                </div>
                <div class="flex items-center mt-2">
                    <i class="fas fa-calendar-alt text-purple-600 mr-3"></i>
                    <span>Born: 5 November 2009</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection