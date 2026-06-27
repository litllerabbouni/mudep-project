{{-- Hero moderne : dégradé MUDEP, typo claire, CTA mis en avant --}}
<style>.tw-hero-modern [x-cloak]{display:none!important}</style>
<div class="tw-hero-modern" x-data="{ currentSlide: 0, totalSlides: 3 }" x-init="$watch('currentSlide', v => { if (v >= totalSlides) currentSlide = 0; if (v < 0) currentSlide = totalSlides - 1; })">
    <section class="relative min-h-[65vh] md:min-h-[70vh] flex flex-col justify-center overflow-hidden hero-mudep-gradient">
        <div class="absolute inset-0 bg-black/10 pointer-events-none" aria-hidden="true"></div>
        <div class="relative z-10 max-w-4xl mx-auto px-5 sm:px-6 lg:px-8 py-14 sm:py-16 md:py-20 text-center">
            @foreach([
                ['title' => 'Solutions Complètes', 'subtitle' => 'Mutuelle pour le Développement de Pliké-Totokro. Solidarité et entraide au service de la communauté.'],
                ['title' => 'Solidarité & Entraide', 'subtitle' => 'Ensemble pour un avenir meilleur. Adhérez à la MUDEP et participez à nos projets de développement.'],
                ['title' => 'Développement Durable', 'subtitle' => 'Des projets concrets au service des populations. Découvrez nos actions et rejoignez-nous.'],
            ] as $i => $slide)
                <div x-show="currentSlide === {{ $i }}"
                     x-transition:enter="transition ease-out duration-400"
                     x-transition:enter-start="opacity-0 transform translate-y-4"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="hero-slide">
                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white tracking-tight mb-4 md:mb-5 leading-tight" style="font-family: 'Plus Jakarta Sans', system-ui, sans-serif; text-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                        {{ $slide['title'] }}
                    </h1>
                    <p class="text-base sm:text-lg md:text-xl text-white/95 max-w-2xl mx-auto mb-8 md:mb-10 leading-relaxed">
                        {{ $slide['subtitle'] }}
                    </p>
                    <a href="{{ route('adhesion.create') }}"
                       class="hero-cta inline-block bg-white text-[#F7941D] font-semibold text-base px-8 py-3.5 rounded-full shadow-lg hover:shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all duration-200">
                        Adhérer en ligne
                    </a>
                </div>
            @endforeach
        </div>

        <button type="button"
                @click="currentSlide = currentSlide - 1; if (currentSlide < 0) currentSlide = totalSlides - 1"
                class="absolute left-3 sm:left-6 md:left-8 top-1/2 -translate-y-1/2 z-20 w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-white/20 hover:bg-white/35 text-white flex items-center justify-center transition-all duration-200 backdrop-blur-sm border border-white/30"
                aria-label="Précédent">
            <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button type="button"
                @click="currentSlide = currentSlide + 1; if (currentSlide >= totalSlides) currentSlide = 0"
                class="absolute right-3 sm:right-6 md:right-8 top-1/2 -translate-y-1/2 z-20 w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-white/20 hover:bg-white/35 text-white flex items-center justify-center transition-all duration-200 backdrop-blur-sm border border-white/30"
                aria-label="Suivant">
            <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>

        <div class="absolute bottom-8 sm:bottom-10 left-1/2 -translate-x-1/2 z-20 flex gap-2.5">
            <button type="button" @click="currentSlide = 0"
                    class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full transition-all duration-200"
                    :class="currentSlide === 0 ? 'bg-white scale-125 ring-2 ring-white/60' : 'bg-white/50 hover:bg-white/80'"
                    aria-label="Slide 1"></button>
            <button type="button" @click="currentSlide = 1"
                    class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full transition-all duration-200"
                    :class="currentSlide === 1 ? 'bg-white scale-125 ring-2 ring-white/60' : 'bg-white/50 hover:bg-white/80'"
                    aria-label="Slide 2"></button>
            <button type="button" @click="currentSlide = 2"
                    class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full transition-all duration-200"
                    :class="currentSlide === 2 ? 'bg-white scale-125 ring-2 ring-white/60' : 'bg-white/50 hover:bg-white/80'"
                    aria-label="Slide 3"></button>
        </div>
    </section>
    <style>
        .hero-mudep-gradient { background: linear-gradient(135deg, #F7941D 0%, #e58519 40%, #39B54A 100%); }
        .hero-cta:hover { background: #fff !important; color: #e58519 !important; }
    </style>
</div>
