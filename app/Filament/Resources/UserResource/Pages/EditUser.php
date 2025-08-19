<?php

namespace App\Filament\Resources\UserResource\Pages;

use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use App\Filament\Resources\UserResource;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Forms;
use Filament\Notifications\Notification;
use Illuminate\Validation\Rules\Password;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            Action::make('change_password')

                // ->icon('heroicon-m-user')
                // ->color('info')
                // ->requiresConfirmation()

                ->schema([

                    TextInput::make('password')
                        ->password()
                        ->required()
                        ->rule(Password::default()),


                    TextInput::make('password_confirmation')
                        ->password()
                        ->same('password')
                        ->rule(Password::default())

                ])
                ->action(function (User $record, array $data) {
                    $record->update([
                        'password' => bcrypt($data['password'])
                    ]);

                    Notification::make()
                        ->title('Password successfully updated!')
                        ->success()
                        ->send();
                })
        ];
    }
}
