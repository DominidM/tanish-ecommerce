<section class="page-hero{{ $bannerUrl ? ' page-hero--image' : '' }}"
    @if ($bannerUrl) style="background-image: url('{{ $bannerUrl }}');" @endif>
    <div class="tanish-container">
        <h1 class="page-hero-title">{{ $pageTitle }}</h1>
        @if (! empty($pageSubtitle))
            <p class="page-hero-subtitle">{{ $pageSubtitle }}</p>
        @endif
    </div>
</section>
