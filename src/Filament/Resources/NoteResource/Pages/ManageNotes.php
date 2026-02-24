<?php

namespace TomatoPHP\FilamentNotes\Filament\Resources\NoteResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Livewire\Attributes\On;
use TomatoPHP\FilamentNotes\Filament\Resources\NoteResource;

class ManageNotes extends ManageRecords
{
    protected static string $resource = NoteResource::class;

    #[On('note_deleted')]
    public function noteDeleted(): void
    {
        $this->resetTable();
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->mutateFormDataUsing(function (array $data) {
                $data['user_id'] = auth()->user()->id;
                $data['user_type'] = config('filament-notes.models.user');

                return $data;
            }),
        ];
    }
}
