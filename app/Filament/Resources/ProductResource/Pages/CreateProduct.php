<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // A multi-select relationship field is not dehydrated into $data (Filament
        // saves the pivot rows itself after create), so read it from raw state.
        $data['category_id'] = collect($this->data['categories'] ?? [])->first();

        return $data;
    }
}
