<?php

namespace App\Filament\Pages;

class CustomSimplePage extends \Filament\Pages\SimplePage
{
    protected \Filament\Support\Enums\Width|string|null $maxWidth = \Filament\Support\Enums\Width::FiveExtraLarge;

    // protected \Filament\Support\Enums\Width|string|null $maxContentWidth = \Filament\Support\Enums\Width::FiveExtraLarge;

    protected string $view = 'filament.pages.custom-simple-page';
}
