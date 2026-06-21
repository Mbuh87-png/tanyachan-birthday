@php
    $images = [
        ["id" => 1, "src" => "images/gallery/tanya-1.jpg", "alt" => "Tanya meme lucu - Dua kali dua berapa ya?"],
        ["id" => 2, "src" => "images/gallery/tanya-2.jpg", "alt" => "Tanya streaming dengan mikrofon"],
        ["id" => 3, "src" => "images/gallery/tanya-3.jpg", "alt" => "Tanya dengan ekspresi cute"],
        ["id" => 4, "src" => "images/gallery/tanya-4.jpg", "alt" => "Tanya tersenyum lebar"],
        ["id" => 5, "src" => "images/gallery/tanya-5.jpg", "alt" => "Tanya dengan ekspresi manis"],
        ["id" => 6, "src" => "images/gallery/tanya-6.jpg", "alt" => "Tanya ekspresi polos sambil ngintip"]
    ];
@endphp

<section class="max-w-6xl mx-auto px-6">
    <div class="text-center mb-12 transition-all duration-700 opacity-0 translate-y-8" data-animate>
        <h2 class="text-3xl font-bold text-cozy-secondary mb-4">Galeri Kenangan</h2>
        <div class="w-24 h-1 bg-cozy-accent mx-auto rounded-full"></div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($images as $index => $image)
            <div class="relative group rounded-lg overflow-hidden cursor-pointer bg-cozy-primary/30 aspect-square shadow-sm hover:shadow-md transition-all duration-700 opacity-0 translate-y-8"
                 data-animate style="transition-delay: {{ $index * 100 }}ms"
                 data-gallery-item="{{ asset($image['src']) }}">
                <img src="{{ asset($image['src']) }}" alt="{{ $image['alt'] }}" loading="lazy"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9IiNFOEQ5QzUiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9InNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM2QjRBM0EiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5JbWFnZSBOb3QgQXZhaWxhYmxlPC90ZXh0Pjwvc3ZnPg=='; this.alt='Image not available';">
                
                <!-- Overlay on hover -->
                <div class="absolute inset-0 bg-cozy-secondary/0 group-hover:bg-cozy-secondary/20 transition-colors flex items-center justify-center opacity-0 group-hover:opacity-100">
                    <span class="text-white bg-black/30 p-3 rounded-full backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Modal Overlay Structure -->
    <div id="gallery-modal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm transition-opacity opacity-0" id="modal-overlay"></div>
        <div class="fixed inset-0 z-10 flex items-center justify-center p-4">
            <div class="relative w-full max-w-4xl max-h-[90vh] flex flex-col justify-center items-center transform scale-95 opacity-0 transition-all duration-300" id="modal-content">
                <button type="button" id="modal-close" class="absolute -top-12 right-0 text-white hover:text-cozy-accent focus:outline-none transition-colors p-2" aria-label="Close modal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <img id="modal-image" src="" alt="Full size preview" class="max-w-full max-h-[85vh] object-contain rounded-md shadow-2xl">
            </div>
        </div>
    </div>
</section>
