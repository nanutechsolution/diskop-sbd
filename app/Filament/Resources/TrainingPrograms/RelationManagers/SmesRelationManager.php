<?php

namespace App\Filament\Resources\TrainingPrograms\RelationManagers;

use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SmesRelationManager extends RelationManager
{
    protected static string $relationship = 'smes';
    protected static ?string $title = 'Peserta UMKM';
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('status')
                    ->label('Status Kelulusan / Partisipasi')
                    ->options([
                        'terdaftar' => 'Terdaftar (Peserta)',
                        'lulus' => 'Lulus / Selesai',
                        'gagal' => 'Gagal / Tidak Hadir',
                    ])
                    ->required()
                    ->default('terdaftar'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Usaha'),
                TextColumn::make('owner_name')
                    ->label('Nama Pemilik'),
                TextColumn::make('status')
                    ->badge()
                    ->label('Status Partisipasi')
                    ->colors([
                        'primary' => 'terdaftar',
                        'success' => 'lulus',
                        'danger' => 'gagal',
                    ]),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // CreateAction::make(),
                AttachAction::make()
                    ->preloadRecordSelect()
                    ->schema(fn(AttachAction $action): array => [
                        $action->getRecordSelect(),
                        Select::make('status')
                            ->label('Status Awal')
                            ->options([
                                'terdaftar' => 'Terdaftar (Peserta)',
                                'lulus' => 'Lulus / Selesai',
                                'gagal' => 'Gagal / Tidak Hadir',
                            ])
                            ->required()
                            ->default('terdaftar'),
                    ]),
            ])
            ->recordActions([
                // EditAction::make(),
                DetachAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
