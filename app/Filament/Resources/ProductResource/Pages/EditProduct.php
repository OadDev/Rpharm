<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // A multi-select relationship field is not dehydrated into $data (Filament
        // syncs the pivot rows itself), so read it from the form's raw state.
        $data['category_id'] = collect($this->data['categories'] ?? [])->first()
            ?? $this->record->category_id;

        return $data;
    }
}
