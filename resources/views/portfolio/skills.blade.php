@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-16">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-center text-gray-800 mb-8">My Skills</h1>
        
        <div class="grid md:grid-cols-2 gap-6">
            <!-- HTML -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between mb-2">
                    <span class="font-semibold">HTML</span>
                    <span class="text-purple-600">46%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="gradient-bg rounded-full h-2" style="width: 46%"></div>
                </div>
                <p class="text-sm text-gray-500 mt-2">Frontend</p>
            </div>

            <!-- JavaScript -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between mb-2">
                    <span class="font-semibold">JavaScript</span>
                    <span class="text-purple-600">25%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="gradient-bg rounded-full h-2" style="width: 25%"></div>
                </div>
                <p class="text-sm text-gray-500 mt-2">Frontend</p>
            </div>

            <!-- Laravel -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between mb-2">
                    <span class="font-semibold">Laravel</span>
                    <span class="text-purple-600">21%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="gradient-bg rounded-full h-2" style="width: 21%"></div>
                </div>
                <p class="text-sm text-gray-500 mt-2">Backend</p>
            </div>

            <!-- CSS -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between mb-2">
                    <span class="font-semibold">CSS</span>
                    <span class="text-purple-600">34%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="gradient-bg rounded-full h-2" style="width: 34%"></div>
                </div>
                <p class="text-sm text-gray-500 mt-2">Frontend</p>
            </div>

            <!-- PHP -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between mb-2">
                    <span class="font-semibold">PHP</span>
                    <span class="text-purple-600">50%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="gradient-bg rounded-full h-2" style="width: 50%"></div>
                </div>
                <p class="text-sm text-gray-500 mt-2">Backend</p>
            </div>

            <!-- MySQL -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between mb-2">
                    <span class="font-semibold">MySQL</span>
                    <span class="text-purple-600">70%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="gradient-bg rounded-full h-2" style="width: 70%"></div>
                </div>
                <p class="text-sm text-gray-500 mt-2">Database</p>
            </div>
        </div>
    </div>
</div>
@endsection