<?php

namespace App\Filament\Pages;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms;
use Filament\Pages\Page;

class CustomExample extends Page implements HasForms
{
    use InteractsWithForms;

    public array $data = [];

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-text';

    protected string $view = 'filament.pages.custom-example';

    protected static string | \UnitEnum | null $navigationGroup = 'Páginas';

//    public function mount()
//    {
//        $this->form->fill();
//    }

    /**
     * Referencias na DOC:
     *  Forms:
     *  Tables:
     *  Infolists:
     */
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name'),
            TextInput::make('email')->email()

        ])
        ->statePath('data');
    }

    public function create()
    {
        dd($this->data);
    }
}
