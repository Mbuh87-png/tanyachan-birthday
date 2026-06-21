<section class="max-w-4xl mx-auto px-6 text-center">
    <div class="relative inline-block transition-all duration-700 opacity-0 translate-y-8" data-animate>
        <div id="surprise-box-container" class="cursor-pointer group relative">
            <!-- Gift box SVG (closed by default) -->
            <div id="gift-box" class="w-32 h-32 md:w-48 md:h-48 mx-auto text-cozy-secondary transition-transform duration-300 hover:scale-110 relative z-10">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-full h-full drop-shadow-xl relative z-20">
                    <path d="M9.375 3a1.875 1.875 0 000 3.75h1.875v4.5H3.375A1.875 1.875 0 011.5 9.375v-.75c0-1.036.84-1.875 1.875-1.875h3.193A3.375 3.375 0 0112 2.753a3.375 3.375 0 015.432 3.997h3.193c1.036 0 1.875.84 1.875 1.875v.75c0 1.036-.84 1.875-1.875 1.875H12.75v-4.5h1.875a1.875 1.875 0 10-1.875-1.875V6.75h-1.5V4.875C11.25 3.839 10.41 3 9.375 3zM3 12.75a.75.75 0 00-.75.75v6.75c0 1.036.84 1.875 1.875 1.875h15.75c1.036 0 1.875-.84 1.875-1.875v-6.75a.75.75 0 00-.75-.75h-7.5v9h-1.5v-9H3z" />
                </svg>
                <!-- Separate lid for animation if possible, but for simplicity we will animate the whole box or use CSS class -->
                <div id="gift-lid" class="absolute top-0 left-0 w-full h-[45%] origin-bottom-right transition-transform z-30"></div>
            </div>
            
            <p id="gift-hint" class="mt-4 text-cozy-secondary/70 font-medium animate-pulse">Klik untuk membuka!</p>
        </div>
        
        <!-- Sparkles effect container -->
        <div id="sparkles-container" class="absolute inset-0 pointer-events-none z-20"></div>
    </div>
    
    <!-- Reveal message (hidden initially) -->
    <div id="reveal-message" class="hidden opacity-0 transform scale-50 transition-all duration-700 mt-12 relative z-10">
        <div class="bg-cozy-card p-8 rounded-2xl shadow-xl border-2 border-cozy-accent relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-cozy-accent/10 to-transparent animate-[run-across_2s_infinite]"></div>
            <p class="text-2xl md:text-3xl font-bold text-cozy-secondary relative z-10">
                Makasih karena sudah hadir di dunia ini, Tanya 🤎
            </p>
        </div>
    </div>
</section>
