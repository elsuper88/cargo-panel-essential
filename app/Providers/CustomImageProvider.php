<?php

namespace App\Providers;

use Swis\Filament\Backgrounds\Contracts\ProvidesImages;
use Swis\Filament\Backgrounds\Image;

class CustomImageProvider implements ProvidesImages
{
    public static function make(): static
    {
        return app(static::class);
    }

    public function getImage(): Image
    {
        return new Image(
            'url("/images/embarques-maritimos-1920x1080.png")',
            'Boston Cargo Express'
        );
    }
}