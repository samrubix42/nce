<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use SplFileInfo;

class GalleryImages
{
    /**
     * Image extensions picked up from the gallery folder.
     *
     * @var list<string>
     */
    private const SUPPORTED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'avif'];

    /**
     * Every image dropped into public/images/gallery, sorted by filename.
     *
     * @return list<array{src: string, alt: string}>
     */
    public static function all(): array
    {
        $directory = public_path('images/gallery');

        if (! File::isDirectory($directory)) {
            return [];
        }

        return collect(File::files($directory))
            ->filter(fn (SplFileInfo $file): bool => in_array(strtolower($file->getExtension()), self::SUPPORTED_EXTENSIONS, true))
            ->sortBy(fn (SplFileInfo $file): string => $file->getFilename())
            ->values()
            ->map(fn (SplFileInfo $file, int $index): array => [
                'src' => asset('images/gallery/'.rawurlencode($file->getFilename())),
                'alt' => 'NCE community gathering, photo '.($index + 1),
            ])
            ->all();
    }
}
