<?php

namespace App\Filament\Resources\CabangResource\Pages;

use App\Filament\Resources\CabangResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCabangs extends ListRecords
{
    protected static string $resource = CabangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah Cabang Baru'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            CabangResource\Widgets\CabangMapWidget::class,
        ];
    }
}
