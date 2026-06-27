{{-- Bannière de page : titre + sous-titre optionnel, couleurs MUDEP --}}
<section class="page-banner py-4 py-md-5 mb-4">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="page-banner-title mb-2">{{ $title }}</h1>
                @if(!empty($subtitle))
                    <p class="page-banner-subtitle mb-0">{{ $subtitle }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
<style>
.page-banner {
    background: linear-gradient(135deg, var(--mudep-orange) 0%, var(--mudep-orange-light) 100%);
    color: var(--mudep-white);
}
.page-banner-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: inherit;
}
@media (min-width: 768px) {
    .page-banner-title { font-size: 2rem; }
}
.page-banner-subtitle {
    font-size: 1rem;
    opacity: 0.95;
}
</style>
