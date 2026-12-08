<?php

use App\Support\GalleryImages;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Title('Navodaya Council of Entrepreneurs (NCE) | Shared roots. Growing together.')]
class extends Component
{
    /**
     * Images shown in the home page gallery strip.
     *
     * @return list<array{src: string, alt: string}>
     */
    #[Computed]
    public function galleryImages(): array
    {
        return GalleryImages::all();
    }
};
