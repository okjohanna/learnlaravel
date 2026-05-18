<x-layout title="Cats">
    <div class="mt-8 flex flex-col min-h-screen items-center">
        <p class="m-2">
            <a id="summon-btn" href="/cats/random" class="btn btn-soft btn-primary mb-4">Summon a new cat</a>
        </p>
        <div class="hover-3d">
            <figure class="max-w-150 rounded-2xl">
                <img
                    id="cat-img"
                    class=""
                    src="{{ $cat->url }}"
                    alt="Tailwind CSS 3D card"
                    @if($cat->needs_no_referrer) referrerpolicy="no-referrer" @endif
                >
            <figure>
            <!-- 8 empty divs needed for the 3D effect -->
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    @vite('resources/js/confetti.js')
</x-layout>

