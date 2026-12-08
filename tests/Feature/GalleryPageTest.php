<?php

use Illuminate\Support\Facades\File;

test('gallery page renders every image from the gallery folder', function () {
    $response = $this->get(route('gallery'))
        ->assertOk()
        ->assertSee('<title>Gallery | Navodaya Council of Entrepreneurs</title>', false);

    collect(File::files(public_path('images/gallery')))
        ->each(fn (SplFileInfo $file) => $response->assertSee('images/gallery/'.rawurlencode($file->getFilename()), false));
});

test('site pages contain no em or en dashes', function (string $routeName) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertDontSee('—', false)
        ->assertDontSee('–', false);
})->with(['home', 'about', 'gallery', 'contact']);
