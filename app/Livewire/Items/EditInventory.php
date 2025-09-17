<?php

namespace App\Livewire\Items;

use App\Models\Inventory;
use App\Models\Item;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class EditInventory extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public Inventory $record;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->record->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Edit the Inventory Item')
                ->description('Update the Inventory Item details as you wish!! ')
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
            ->model($this->record);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $this->record->update($data);

        // notification success
        Notification::make()->title('Inventory Item Updated!')
        ->success()
        ->body("Inventory Item {$this->record->name} has been updated successfully.")
        ->send();
        // go to item details page
        $this->redirectRoute('inventories.index', $this->record);
    }

    public function render(): View
    {
        return view('livewire.items.edit-inventory');
    }
}
