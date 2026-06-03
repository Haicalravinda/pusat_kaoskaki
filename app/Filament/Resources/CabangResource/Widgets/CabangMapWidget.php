<?php

namespace App\Filament\Resources\CabangResource\Widgets;

use App\Models\Cabang;
use Filament\Widgets\Widget;

class CabangMapWidget extends Widget
{
    protected static string $view = 'filament.resources.cabang-resource.widgets.cabang-map-widget';

    protected int | string | array $columnSpan = 'full';

    public function getCabangData(): array
    {
        return Cabang::whereNotNull('latitude')->whereNotNull('longitude')->get()->toArray();
    }
}
