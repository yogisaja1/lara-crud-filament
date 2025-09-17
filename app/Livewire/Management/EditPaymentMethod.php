<?php

namespace App\Livewire\Management;

use App\Models\PaymentMethod;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class EditPaymentMethod extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public PaymentMethod $record;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->record->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Edit the Payment Method')
                ->description('Update the payment method details as you wish!! ')
                ->columns(1)
                ->schema([
                    TextInput::make('name'),
                    Textarea::make('description')->label('Description')
                    ->rows(3),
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
        Notification::make()->title('Payment Method Updated!')
        ->success()
        ->body("Payment Method {$this->record->name} has been updated successfully.")
        ->send();
        // go to payment method details page
        $this->redirectRoute('payment-method.index', $this->record);
    }

    public function render(): View
    {
        return view('livewire.management.edit-payment-method');
    }
}
