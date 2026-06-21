@php
    $favorites = [
        ["text" => "Tidur 24/7 💤"],
        ["text" => "Makan 🍞"],
        ["text" => "Tempat hangat & nyaman ☕"],
        ["text" => "Dengerin musik 🎧"],
        ["text" => "Main game 🎮"],
        ["text" => "Di rumah aja 🏠"],
        ["text" => "Warga Nekonation 🤎"]
    ];
@endphp

<section class="max-w-6xl mx-auto px-6">
    <div class="text-center mb-12 transition-all duration-700 opacity-0 translate-y-8" data-animate>
        <h2 class="text-3xl font-bold text-cozy-secondary mb-4">Hal yang Tanya Suka</h2>
        <div class="w-24 h-1 bg-cozy-accent mx-auto rounded-full"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($favorites as $index => $fav)
            <div class="bg-cozy-card rounded-xl p-6 shadow-md border border-cozy-primary/50 flex items-center justify-center text-center transition-all duration-700 opacity-0 translate-y-8 hover:-translate-y-2 hover:shadow-lg hover:border-cozy-accent cursor-default group" 
                 data-animate style="transition-delay: {{ $index * 100 }}ms">
                <p class="text-xl font-medium text-cozy-text group-hover:text-cozy-secondary transition-colors">
                    {{ $fav['text'] }}
                </p>
            </div>
        @endforeach
    </div>
</section>
