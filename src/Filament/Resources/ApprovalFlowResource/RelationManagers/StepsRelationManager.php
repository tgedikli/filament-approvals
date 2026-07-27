<?php

namespace EightyNine\Approvals\Filament\Resources\ApprovalFlowResource\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class StepsRelationManager extends RelationManager
{
    protected static string $relationship = 'steps';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(12)
            ->components([
                Select::make('role_id')
                    ->searchable()
                    ->label('Role')
                    ->helperText('Who should approve in this step?')
                    ->options(fn () => ((string) config('process_approval.roles_model'))::get()
                        ->map(fn ($model) => [
                            'name' => str($model->name)
                                ->replace('_', ' ')
                                ->title()
                                ->toString(),
                            'id' => $model->id,
                        ])->pluck('name', 'id'))
                    ->columnSpan(6)
                    ->native(false),
                Select::make('action')
                    ->helperText('What should be done in this step?')
                    ->native(false)
                    ->default('APPROVE')
                    ->columnSpan(4)
                    ->options([
                        'APPROVE' => __('filament-approvals::approvals.actions.approve'),
                        'VERIFY' => __('filament-approvals::approvals.actions.verify'),
                        'CHECK' => __('filament-approvals::approvals.actions.check'),
                    ]),
                TextInput::make('order')
                    ->label('Order')
                    ->type('number')
                    ->columnSpan(2)
                    ->default(fn ($livewire) => $livewire->ownerRecord->steps->count() + 1),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->reorderable('order')
            ->defaultSort('order', 'asc')
            ->columns([
                Tables\Columns\TextColumn::make('order')->label('Order'),
                Tables\Columns\TextColumn::make('role.name'),
                Tables\Columns\TextColumn::make('action'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->icon('heroicon-s-plus')
                    ->label(__('filament-approvals::approvals.actions.add_step')),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
