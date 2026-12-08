{{-- Full-screen image viewer. The parent x-data must provide images, lightboxIndex, close(), next() and prev(). --}}
<template x-teleport="body">
    <div
        x-show="lightboxIndex !== null"
        x-cloak
        x-transition.opacity
        @click.self="close()"
        class="fixed inset-0 z-[100] bg-[#061c2b]/90 backdrop-blur-sm flex items-center justify-center p-4 sm:p-10"
        role="dialog"
        aria-modal="true"
        aria-label="Gallery image viewer">
        <img
            :src="lightboxIndex !== null ? images[lightboxIndex].src : ''"
            :alt="lightboxIndex !== null ? images[lightboxIndex].alt : ''"
            class="max-h-full max-w-full rounded-lg shadow-2xl object-contain select-none">

        <button
            type="button"
            @click="close()"
            class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50"
            aria-label="Close gallery">
            &times;
        </button>
        <button
            type="button"
            @click="prev()"
            class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50"
            aria-label="Previous image">
            &larr;
        </button>
        <button
            type="button"
            @click="next()"
            class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50"
            aria-label="Next image">
            &rarr;
        </button>
        <span
            class="absolute bottom-4 left-1/2 -translate-x-1/2 text-xs font-semibold tracking-[0.16em] text-white/70"
            x-text="lightboxIndex !== null ? (lightboxIndex + 1) + ' / ' + images.length : ''"></span>
    </div>
</template>
