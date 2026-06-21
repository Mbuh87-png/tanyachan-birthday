import './bootstrap';

class NavigationSystem {
    init() {
        const ctaButtons = document.querySelectorAll('[data-scroll-target]');
        ctaButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const targetId = button.getAttribute('data-scroll-target');
                this.scrollToSection(targetId);
            });
        });
    }

    scrollToSection(sectionId) {
        const element = document.getElementById(sectionId);
        if (element) {
            element.scrollIntoView({ behavior: 'smooth' });
        }
    }
}

class AnimationSystem {
    init() {
        this.observeScrollAnimations();
        this.wireGiftBox();
    }

    observeScrollAnimations() {
        const elements = document.querySelectorAll('[data-animate]');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('opacity-0', 'translate-y-8');
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2, rootMargin: '0px 0px -50px 0px' });

        elements.forEach(el => observer.observe(el));
    }

    wireGiftBox() {
        const container = document.getElementById('surprise-box-container');
        if (!container) return;

        let isOpened = false;

        container.addEventListener('click', () => {
            if (isOpened) return;
            isOpened = true;
            this.playGiftBoxAnimation();
        });
    }

    playGiftBoxAnimation() {
        const giftBox = document.getElementById('gift-box');
        const hint = document.getElementById('gift-hint');
        const revealMessage = document.getElementById('reveal-message');
        const sparklesContainer = document.getElementById('sparkles-container');

        // 1. Shake animation
        giftBox.classList.add('animate-shake');
        if (hint) hint.style.display = 'none';

        setTimeout(() => {
            giftBox.classList.remove('animate-shake');
            giftBox.classList.add('scale-125');

            // 2. Lid open animation (simulate by rotating box)
            giftBox.style.transform = 'rotate(15deg) translateY(-20px)';
            
            // 3. Sparkles
            for (let i = 0; i < 15; i++) {
                const sparkle = document.createElement('div');
                sparkle.innerHTML = '✨';
                sparkle.className = 'absolute text-2xl transition-all duration-1000 transform scale-0';
                sparkle.style.left = `50%`;
                sparkle.style.top = `50%`;
                sparklesContainer.appendChild(sparkle);

                requestAnimationFrame(() => {
                    const angle = Math.random() * Math.PI * 2;
                    const distance = 50 + Math.random() * 150;
                    sparkle.style.transform = `translate(${Math.cos(angle) * distance}px, ${Math.sin(angle) * distance}px) scale(${0.5 + Math.random()})`;
                    sparkle.style.opacity = '0';
                });

                setTimeout(() => sparkle.remove(), 1000);
            }

            // 4. Reveal message
            setTimeout(() => {
                revealMessage.classList.remove('hidden');
                // trigger reflow
                void revealMessage.offsetWidth;
                revealMessage.classList.remove('opacity-0', 'scale-50');
                revealMessage.classList.add('opacity-100', 'scale-100');
            }, 300);

        }, 500);
    }
}

class GalleryModal {
    init() {
        this.modal = document.getElementById('gallery-modal');
        this.modalOverlay = document.getElementById('modal-overlay');
        this.modalContent = document.getElementById('modal-content');
        this.modalImage = document.getElementById('modal-image');
        this.closeBtn = document.getElementById('modal-close');
        
        if (!this.modal) return;

        const galleryItems = document.querySelectorAll('[data-gallery-item]');
        
        galleryItems.forEach(item => {
            item.addEventListener('click', () => {
                const src = item.getAttribute('data-gallery-item');
                this.open(src);
            });
        });

        this.closeBtn.addEventListener('click', () => this.close());
        this.modalOverlay.addEventListener('click', () => this.close());
        
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') this.close();
        });
    }

    open(src) {
        this.modalImage.src = src;
        this.modal.classList.remove('hidden');
        
        // Trigger reflow
        void this.modal.offsetWidth;
        
        this.modalOverlay.classList.remove('opacity-0');
        this.modalOverlay.classList.add('opacity-100');
        
        this.modalContent.classList.remove('opacity-0', 'scale-95');
        this.modalContent.classList.add('opacity-100', 'scale-100');

        document.body.style.overflow = 'hidden'; // Prevent scrolling
    }

    close() {
        if (this.modal.classList.contains('hidden')) return;

        this.modalOverlay.classList.remove('opacity-100');
        this.modalOverlay.classList.add('opacity-0');
        
        this.modalContent.classList.remove('opacity-100', 'scale-100');
        this.modalContent.classList.add('opacity-0', 'scale-95');

        setTimeout(() => {
            this.modal.classList.add('hidden');
            this.modalImage.src = '';
            document.body.style.overflow = ''; // Restore scrolling
        }, 300);
    }
}

class EasterEggSystem {
    constructor() {
        this.targetSequence = ['k', 'u', 'c', 'i', 'm'];
        this.keySequence = [];
        this.lastTriggerTime = 0;
        this.cooldownDuration = 10000;
        this.audio = new Audio('/sounds/meow.mp3');
    }

    init() {
        document.addEventListener('keydown', (e) => this.handleKeyPress(e));
    }

    handleKeyPress(e) {
        const key = e.key.toLowerCase();
        
        // Only track alphabetic characters for simplicity
        if (!/^[a-z]$/.test(key)) {
            this.keySequence = [];
            return;
        }

        this.keySequence.push(key);

        // Keep sequence to the length of target
        if (this.keySequence.length > this.targetSequence.length) {
            this.keySequence.shift();
        }

        // Check match
        if (this.keySequence.join('') === this.targetSequence.join('')) {
            if (this.canTrigger()) {
                this.trigger();
            }
            this.keySequence = []; // reset after success
        }
    }

    canTrigger() {
        return (Date.now() - this.lastTriggerTime) >= this.cooldownDuration;
    }

    trigger() {
        this.lastTriggerTime = Date.now();
        
        // Play sound
        this.audio.currentTime = 0;
        this.audio.play().catch(e => console.warn('Audio play failed:', e));

        // Create cat animation container
        const cat = document.createElement('div');
        cat.innerHTML = '<span style="font-size: 8rem; transform: scaleX(-1); display: inline-block;">🐈</span>';
        cat.className = 'fixed bottom-10 right-0 z-[100] animate-run pointer-events-none';
        document.body.appendChild(cat);

        // Paw prints
        const pawContainer = document.createElement('div');
        pawContainer.className = 'fixed inset-0 z-[90] pointer-events-none';
        document.body.appendChild(pawContainer);

        for (let i = 0; i < 5; i++) {
            setTimeout(() => {
                const paw = document.createElement('div');
                paw.innerHTML = '🐾';
                paw.className = 'absolute text-4xl opacity-0 transition-opacity duration-500';
                paw.style.left = `${20 + i * 15}%`;
                paw.style.bottom = `${10 + (i % 2) * 5}%`;
                paw.style.transform = `rotate(${Math.random() * 40 - 20}deg)`;
                pawContainer.appendChild(paw);

                // Fade in
                requestAnimationFrame(() => {
                    paw.style.opacity = '0.4';
                });

                // Fade out
                setTimeout(() => {
                    paw.style.opacity = '0';
                    setTimeout(() => paw.remove(), 500);
                }, 2000);
            }, i * 500);
        }

        // Popup
        const popup = document.createElement('div');
        popup.className = 'fixed top-10 left-1/2 transform -translate-x-1/2 z-[110] bg-cozy-card border-2 border-cozy-accent rounded-xl p-6 shadow-2xl transition-all duration-300 opacity-0 translate-y-[-20px] text-center min-w-[300px]';
        popup.innerHTML = `
            <h3 class="text-xl font-bold text-cozy-secondary mb-2">KUCIM TERDETEKSI! 🐱✨</h3>
            <p class="text-cozy-text">Nyaaa~ Pasukan kucing Tanya datang!</p>
        `;
        document.body.appendChild(popup);

        requestAnimationFrame(() => {
            popup.classList.remove('opacity-0', 'translate-y-[-20px]');
            popup.classList.add('opacity-100', 'translate-y-0');
        });

        // Cleanup
        setTimeout(() => {
            popup.classList.remove('opacity-100', 'translate-y-0');
            popup.classList.add('opacity-0', 'translate-y-[-20px]');
            setTimeout(() => popup.remove(), 300);
        }, 3000);

        setTimeout(() => {
            cat.remove();
            pawContainer.remove();
        }, 5500);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new NavigationSystem().init();
    new AnimationSystem().init();
    new GalleryModal().init();
    new EasterEggSystem().init();
});
