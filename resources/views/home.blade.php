@extends('layouts.app')

@section('content')
    <main class="min-h-screen overflow-hidden">
        <div id="hero-section">
            <x-hero-section />
        </div>
        
        <div id="message-section" class="py-16">
            <x-message-card />
        </div>
        
        <div id="favorites-section" class="py-16">
            <x-favorites-grid />
        </div>
        
        <div id="gallery-section" class="py-16">
            <x-gallery />
        </div>
        
        <div id="surprise-section" class="py-16 min-h-[50vh] flex items-center justify-center">
            <x-surprise-box />
        </div>
        
        <div id="footer-section">
            <x-footer />
        </div>
    </main>
@endsection
