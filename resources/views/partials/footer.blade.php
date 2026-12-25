<div class="mt-auto">
<div class="overpass bg-main mt-5 pt-5 pb-4">
    <div class="container">
        <div class="row gy-4 align-items-start justify-content-between">
            <div class="col-lg-5 col-md-12 text-center text-lg-start">
                <a href="{{ url('/') }}" class="d-inline-block mb-2">
                    <img src="{{ url('/asset/img/banner.png') }}" alt="Kiroku" width="140px">
                </a>
                <p class="fs-small text-gray-v2 mb-0 mx-auto mx-lg-0" style="max-width: 280px; line-height: 1.6;">
                    Discover anime, manage your watchlist, and save your favorites.
                </p>
            </div>

            <div class="col-lg-3 col-6 text-center text-lg-start">
                <div class="fs-xsmall text-uppercase text-blue-light fw-bold mb-3" style="letter-spacing: 0.08em;">Discover</div>
                <a href="{{ url('/anime/top') }}" class="fs-small text-gray-v2 fw-bold d-block text-hover-white mb-2">Top Anime</a>
                <a href="{{ url('/anime/this-season') }}" class="fs-small text-gray-v2 fw-bold d-block text-hover-white mb-2">This Season</a>
                <a href="{{ url('/anime/next-season') }}" class="fs-small text-gray-v2 fw-bold d-block text-hover-white mb-2">Next Season</a>
                <a href="{{ url('/anime') }}" class="fs-small text-gray-v2 fw-bold d-block text-hover-white">All Time Popular</a>
            </div>

            <div class="col-lg-3 col-6 text-center text-lg-start">
                <div class="fs-xsmall text-uppercase text-blue-light fw-bold mb-3" style="letter-spacing: 0.08em;">Connect</div>
                <a target="_blank" rel="noopener noreferrer" href="https://github.com/bintangalsyahadat" class="fs-small text-gray-v2 fw-bold d-block text-hover-white mb-2">
                    <i class="fa-brands fa-github me-1"></i> GitHub
                </a>
                <a target="_blank" rel="noopener noreferrer" href="https://tenrai.org" class="fs-small text-gray-v2 fw-bold d-block text-hover-white">
                    <i class="fa-solid fa-database me-1"></i> Tenrai API
                </a>
            </div>
        </div>
    </div>
</div>
<footer class="overpass fs-xsmall text-center bg-dark text-gray-v2 fw-bold py-3 border-top border-secondary border-opacity-25">
    &copy; {{ date("Y") }} <a href="{{ url('/') }}" class="text-gray-v2 text-hover-white fw-bold">Kiroku</a> by <a href="https://munn.web.id" target="_blank" rel="noopener noreferrer" class="text-blue-light fw-bold">Munn</a>.
</footer>
</div>