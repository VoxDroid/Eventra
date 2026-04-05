<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Filament\Resources\Organizations\Pages;

use App\Filament\Resources\Organizations\OrganizationResource;
use App\Models\Organization;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditOrganization extends EditRecord
{
    protected static string $resource = OrganizationResource::class;

    #[\Override]
    protected function getHeaderActions(): array
    {
        return [
            Action::make('add_member')
                ->label('Add Member')
                ->icon('heroicon-o-user-plus')
                ->color('primary')
                ->authorize(fn (): bool => auth()->user()?->can('ManageOrganizationMembers') ?? false)
                ->visible(fn (): bool => auth()->user()?->can('ManageOrganizationMembers') ?? false)
                ->form([
                    Select::make('user_id')
                        ->label('User')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->options(fn (): array => User::query()
                            ->orderBy('name')
                            ->get()
                            ->mapWithKeys(fn (User $user): array => [$user->id => $user->name.' ('.$user->email.')'])
                            ->all()),
                    Select::make('role')
                        ->label('Organization Role')
                        ->native(false)
                        ->required()
                        ->default('member')
                        ->options([
                            'owner' => 'Owner',
                            'admin' => 'Admin',
                            'member' => 'Member',
                        ]),
                ])
                ->action(function (array $data): void {
                    /** @var Organization $organization */
                    $organization = $this->record;

                    $userId = (int) ($data['user_id'] ?? 0);
                    $role = (string) ($data['role'] ?? 'member');

                    if ($userId <= 0) {
                        Notification::make()
                            ->title('Invalid member selection')
                            ->danger()
                            ->send();

                        return;
                    }

                    $organization->members()->syncWithoutDetaching([
                        $userId => ['role' => $role],
                    ]);

                    $organization->members()->updateExistingPivot($userId, [
                        'role' => $role,
                    ]);

                    Notification::make()
                        ->title('Organization member saved')
                        ->success()
                        ->body('Membership has been updated successfully.')
                        ->send();

                    $organization->refresh();
                }),
            DeleteAction::make(),
        ];
    }
}
