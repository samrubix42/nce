<?php

use Illuminate\Support\Facades\File;

test('home page renders every image from the gallery folder in the auto-scrolling gallery', function () {
    $response = $this->get(route('home'))
        ->assertOk()
        ->assertSee('id="gallery"', false)
        ->assertSee('Moments from the Network')
        ->assertSee(route('gallery'), false);

    collect(File::files(public_path('images/gallery')))
        ->each(fn (SplFileInfo $file) => $response->assertSee('images/gallery/'.rawurlencode($file->getFilename()), false));
});
