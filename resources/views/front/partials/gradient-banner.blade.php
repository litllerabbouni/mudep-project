{{-- Bannière type "Contactez-nous" : gradient orange → vert, texte à gauche, optionnellement un bouton. Utilisable sur toutes les pages. --}}
<section class="relative min-h-[45vh] flex flex-col justify-center overflow-hidden" style="background: linear-gradient(to right, #F7941D, #39B54A);">
    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-16 md:py-20">
        <div class="max-w-2xl text-left">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold text-white tracking-tight mb-4 md:mb-5">
                {{ $title }}
            </h1>
            @if(!empty($subtitle))
                <p class="text-lg md:text-xl text-white leading-relaxed mb-8 md:mb-10">
                    {{ $subtitle }}
                </p>
            @endif
            @if(!empty($button_text) && !empty($button_link))
                <a href="{{ $button_link }}"
                   class="inline-block bg-white text-gray-900 font-medium text-base px-6 py-3 rounded-xl shadow-md hover:shadow-lg hover:bg-gray-50 transition-all duration-200">
                    {{ $button_text }}
                </a>
            @endif
        </div>
    </div>
</section>
