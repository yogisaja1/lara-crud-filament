<?php

namespace App\Livewire\Items;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use App\Models\Item;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Livewire\Component;

class CreateItem extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Add the Item')
                ->description('Fill in the form to add new item.')
                ->columns(2)
                ->schema([
                    TextInput::make('name')->label('Item Name')
                    ->required(),
                    TextInput::make('sku')->unique()->unique()->required(),
                    TextInput::make('price')->prefix('$')->numeric()->unique()->required(),
                    ToggleButtons::make('status')
                    ->label('Is this Item active')
                    ->options([
                        'active'=> 'Active',
                        'inactive'=> 'In Active',
                    ])
                    ->default('active')
                    ->grouped()
                ])
            ])
            ->statePath('data')
            ->model(Item::class);
    }

    public function create(): void
    {
        $data = $this->form->getState();

        $record = Item::create($data);

        $this->form->model($record)->saveRelationships();

        Notification::make()
            ->title('Item Created!')
            ->success()
            ->body("Item {$record->name} has been created successfully!")
            ->send();
    }

    public function render(): View
    {
        return view('livewire.items.create-item');
    }
}
