<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Artisan;

class Settings extends Page implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    protected string $view = 'filament.pages.settings';

    public ?array $data = [];

    public function mount()
    {
        if (!auth()->user()->can('ManageSettings')) {
            abort(403);
        }

        $this->fillForm();
    }

    protected function fillForm(): void
    {
        $this->data = [
            'system_name' => Setting::get('system_name', 'Eventra'),
            'contact_email' => Setting::get('contact_email', 'admin@eventra.local'),
            'allow_submissions' => (bool) Setting::get('allow_submissions', true),
            'require_email_verification' => (bool) Setting::get('require_email_verification', true),
            'max_event_duration' => (int) Setting::get('max_event_duration', 48),
            'maintenance_mode' => app()->isDownForMaintenance(),
        ];
    }

    public function settingsSchema(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('General Configuration')
                    ->description('Universal system settings')
                    ->schema([
                        TextInput::make('system_name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('contact_email')
                            ->email()
                            ->required(),
                        TextInput::make('max_event_duration')
                            ->numeric()
                            ->label('Max Event Duration (Hours)')
                            ->default(48),
                    ])->columns(2),

                Section::make('Security & Permissions')
                    ->description('Access control and workflow settings')
                    ->schema([
                        Toggle::make('allow_submissions')
                            ->label('Allow Event Submissions')
                            ->helperText('If disabled, the submission form will be hidden from users.'),
                        Toggle::make('require_email_verification')
                            ->label('Require Email Verification')
                            ->helperText('Restrict submission and commenting to verified users.'),
                    ])->columns(2),

                Section::make('System Maintenance')
                    ->description('Control system accessibility')
                    ->schema([
                        Toggle::make('maintenance_mode')
                            ->label('Maintenance Mode')
                            ->helperText('Turn on to restrict the public frontend to administrators only.')
                            ->reactive(),
                    ]),
            ]);
    }

    protected function getSchemas(): array
    {
        return [
            'settingsSchema',
        ];
    }

    public function save()
    {
        $data = $this->data;

        Setting::set('system_name', $data['system_name']);
        Setting::set('contact_email', $data['contact_email']);
        Setting::set('allow_submissions', $data['allow_submissions'], 'boolean');
        Setting::set('require_email_verification', $data['require_email_verification'], 'boolean');
        Setting::set('max_event_duration', $data['max_event_duration'], 'integer');

        if ($data['maintenance_mode']) {
            Artisan::call('down', [
                '--secret' => 'eventra-secret',
                '--render' => 'errors.503',
            ]);
        } else {
            Artisan::call('up');
        }

        Notification::make()
            ->title('Settings Saved')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('filament-panels::resources/pages/edit-record.form.actions.save.label'))
                ->submit('save'),
        ];
    }
}
