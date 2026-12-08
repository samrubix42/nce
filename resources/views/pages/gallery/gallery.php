<?php

use App\Support\GalleryImages;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Title('Gallery | Navodaya Council of Entrepreneurs')]
class extends Component
{
    /**
     * Images shown on the gallery page.
     *
     * @return list<array{src: string, alt: string}>
     */
    #[Computed]
    public function galleryImages(): array
    {
        return GalleryImages::all();
    }
};
