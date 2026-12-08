<div>

    <!-- ========================================================================= -->
    <!-- 1. STATIC PAGE HERO (Inner-page banner with solid brand color) -->
    <!-- ========================================================================= -->
    <section class="relative bg-[#0a4f75] text-white border-b border-[#073a54] overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
            <nav class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.16em] text-white/70" aria-label="Breadcrumb" data-reveal>
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                <span class="text-white/40">/</span>
                <span class="text-white">Gallery</span>
            </nav>

            <div class="mt-6 max-w-3xl" data-reveal data-reveal-delay="100">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white leading-[1.05]">
                    Gallery
                </h1>
                <p class="mt-4 text-base sm:text-lg text-white/80 leading-relaxed">
                    Moments from our chapter meets, conclaves, and community gatherings, where Navodayan entrepreneurs connect, learn, and grow together.
                </p>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 2. PHOTO GRID (Masonry columns with lightbox) -->
    <!-- ========================================================================= -->
    @php($galleryImages = $this->galleryImages)
    <section
        class="py-16 sm:py-24 bg-white border-b border-[#dce5e8]"
        x-data="{
            images: @js($galleryImages),
            lightboxIndex: null,
            open(index) {
                this.lightboxIndex = index;
            },
            close() {
                this.lightboxIndex = null;
            },
            next() {
                this.lightboxIndex = (this.lightboxIndex + 1) % this.images.length;
            },
            prev() {
                this.lightboxIndex = (this.lightboxIndex - 1 + this.images.length) % this.images.length;
            }
        }"
        @keydown.escape.window="close()"
        @keydown.arrow-right.window="lightboxIndex !== null && next()"
        @keydown.arrow-left.window="lightboxIndex !== null && prev()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (count($galleryImages) > 0)
                <ul class="columns-1 sm:columns-2 lg:columns-3 gap-4 sm:gap-6" data-reveal-group>
                    @foreach ($galleryImages as $index => $image)
                        <li class="mb-4 sm:mb-6 break-inside-avoid">
                            <button
                                type="button"
                                @click="open({{ $index }})"
                                class="group relative block w-full overflow-hidden rounded-xl border border-[#dce5e8] bg-[#f6f7f4] shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#147cb5]/40"
                                aria-label="Open {{ $image['alt'] }}">
                                <img
                                    src="{{ $image['src'] }}"
                                    alt="{{ $image['alt'] }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="w-full h-auto select-none transition duration-700 ease-out group-hover:scale-105">
                                <span class="absolute inset-0 bg-[#082f49]/0 group-hover:bg-[#082f49]/25 transition duration-300 flex items-center justify-center">
                                    <span class="w-11 h-11 rounded-full bg-white/95 text-[#102f43] flex items-center justify-center opacity-0 scale-90 group-hover:opacity-100 group-hover:scale-100 transition duration-300">
                                        <i data-lucide="expand" class="w-4 h-4"></i>
                                    </span>
                                </span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-center text-base text-[#526875]">
                    Photos from our gatherings will appear here soon.
                </p>
            @endif
        </div>

        <x-public.gallery.lightbox />
    </section>

</div>
