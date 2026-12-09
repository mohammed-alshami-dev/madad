<?php

use App\Support\ImageStore;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('stores raster uploads as resized webp', function () {
    Storage::fake('custom');

    $path = ImageStore::store(UploadedFile::fake()->image('big.jpg', 3000, 2000), 'uploads/campaigns');

    expect($path)->toStartWith('uploads/campaigns/')->toEndWith('.webp');
    Storage::disk('custom')->assertExists($path);
    expect(getimagesizefromstring(Storage::disk('custom')->get($path))[0])->toBe(ImageStore::MAX_WIDTH);
});

it('keeps svg uploads untouched', function () {
    Storage::fake('custom');

    $path = ImageStore::store(UploadedFile::fake()->create('icon.svg', 1, 'image/svg+xml'), 'uploads/services');

    expect($path)->not->toEndWith('.webp');
});
