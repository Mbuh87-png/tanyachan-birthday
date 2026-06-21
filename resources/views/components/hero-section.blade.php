<section class="min-h-screen relative flex flex-col items-center justify-center text-center p-6 bg-cozy-bg overflow-hidden">
    <!-- Decorative overlays (warm lighting) -->
    <div class="absolute inset-0 bg-gradient-to-b from-transparent to-[#F2C66D]/10 pointer-events-none"></div>
    <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_center,rgba(232,217,197,0.2)_0%,transparent_70%)] pointer-events-none"></div>
    
    <!-- Floating particles container -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none" id="particles-container">
        <div class="absolute top-1/4 left-1/4 w-4 h-4 rounded-full bg-[#F2C66D]/30 animate-float" style="animation-delay: 0s;"></div>
        <div class="absolute top-1/3 right-1/4 w-6 h-6 rounded-full bg-[#F2C66D]/20 animate-float" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-1/4 left-1/3 w-3 h-3 rounded-full bg-[#F2C66D]/40 animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 right-1/3 w-5 h-5 rounded-full bg-[#F2C66D]/25 animate-float" style="animation-delay: 1.5s;"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-3xl mx-auto flex flex-col items-center">
        <div class="w-24 h-24 mb-6 rounded-full bg-cozy-primary shadow-inner flex items-center justify-center animate-float">
            <span class="text-4xl">🐱</span>
        </div>

        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-cozy-secondary mb-4 drop-shadow-sm">
            Selamat Ulang Tahun, <br class="md:hidden" />
            <span class="text-cozy-text text-shadow-glow">Nekomura Tanya!</span> 🐱🤎
        </h1>
        
        <p class="text-lg md:text-xl text-cozy-text/80 mb-10 max-w-xl">
            Hadiah kecil penuh kasih dari Warga Nekonation
        </p>

        <button data-scroll-target="message-section" class="hero-cta group relative inline-flex items-center justify-center px-8 py-4 font-bold text-cozy-bg bg-cozy-secondary rounded-full overflow-hidden shadow-lg transition-transform hover:scale-105 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-cozy-accent/50">
            <span class="relative z-10 flex items-center gap-2">
                Buka Hadiahnya <span class="group-hover:translate-y-1 transition-transform">👇</span>
            </span>
            <div class="absolute inset-0 h-full w-full bg-white/20 transform scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-300"></div>
        </button>
    </div>
</section>
