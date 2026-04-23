<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user';

    protected string $view = 'filament.pages.profile-settings';

    protected static ?string $title = 'Profile Settings';

    protected static ?string $slug = 'profile-settings';

    protected static bool $shouldRegisterNavigation = false;

    public ?array $data = [];

    public function mount(): void
    {
        $user = Auth::user();

        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,
            'role' => method_exists($user, 'getRoleNames') ? $user->getRoleNames()->first() : 'User',
            'theme' => $user->theme ?? 'system',
            'current_password' => '',
            'new_password' => '',
            'new_password_confirmation' => '',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Account Information')
                    ->schema([
                        TextInput::make('name')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('role')
                            ->label('Role')
                            ->disabled()
                            ->dehydrated(false),
                    ])
                    ->columns(2),

                Section::make('Security')
                    ->schema([
                        TextInput::make('current_password')
                            ->label('Current Password')
                            ->password()
                            ->revealable(),

                        TextInput::make('new_password')
                            ->label('New Password')
                            ->password()
                            ->revealable()
                            ->rule(Password::default()),

                        TextInput::make('new_password_confirmation')
                            ->label('Confirm New Password')
                            ->password()
                            ->revealable()
                            ->same('new_password'),
                    ])
                    ->columns(2),

                Section::make('Preferences')
                    ->schema([
                        Select::make('theme')
                            ->label('Theme')
                            ->options([
                                'light' => 'Light',
                                'dark' => 'Dark',
                                'system' => 'System',
                            ])
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }

    public function save(): void
    {
        $user = Auth::user();
        $data = $this->form->getState();

        $user->name = $data['name'];

        if (array_key_exists('theme', $data)) {
            $user->theme = $data['theme'];
        }

        if (! empty($data['new_password'])) {
            if (empty($data['current_password']) || ! Hash::check($data['current_password'], $user->password)) {
                Notification::make()
                    ->title('Wrong current password')
                    ->danger()
                    ->send();

                return;
            }

            if (($data['new_password_confirmation'] ?? null) !== $data['new_password']) {
                Notification::make()
                    ->title('Password confirmation does not match')
                    ->danger()
                    ->send();

                return;
            }

            $user->password = Hash::make($data['new_password']);
        }

        $user->save();

        Notification::make()
            ->title('Profile updated')
            ->success()
            ->send();

        $theme = $user->theme ?? 'system';

        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,
            'role' => method_exists($user, 'getRoleNames') ? $user->getRoleNames()->first() : 'User',
            'theme' => $user->theme ?? 'system',
            'current_password' => '',
            'new_password' => '',
            'new_password_confirmation' => '',
        ]);

        $this->js(<<<JS
            const theme = '{$theme}';

            localStorage.setItem('theme', theme);

            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            } else if (theme === 'light') {
                document.documentElement.classList.remove('dark');
            } else {
                if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }

            window.location.reload();
        JS);
    }
}