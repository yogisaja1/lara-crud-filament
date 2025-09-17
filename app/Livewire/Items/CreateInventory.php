<?php

namespace App\Livewire\Items;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use App\Models\Inventory;
use App\Models\Item;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Livewire\Component;

class CreateInventory extends Component implements HasActions, HasSchemas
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
                Section::make('Add the Inventory Item.')
                ->description('Add the Inventory Item details. ')
                ->columns(2)
                ->schema([
                    // item name by select
                    Select::make('item_id')->label('Item Name')
                    ->options(Item::all()->pluck('name', 'id'))
                    ->searchable(),
                    // quantity
                    TextInput::make('quantity')->label('Quantity')->numeric(),
                ])
            ])
            ->statePath('data')
            ->model(Inventory::class);
    }

    public function create(): void
    {
        $data = $this->form->getState();

        $record = Inventory::create($data);

        $this->form->model($record)->saveRelationships();

        Notification::make()
        ->title('Inventory Item Created!')
        ->success()
        ->body("Inventory created successfully!")
        ->send();

        
    }

    public function render(): View
    {
        return view('livewire.items.create-inventory');
    }
}
