<?php

namespace App\Filament\Resources\Consultations;

use App\Filament\Resources\Consultations\Pages\ManageConsultations;
use App\Models\Consultation;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ConsultationResource extends Resource
{
    protected static ?string $model = Consultation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'customer_name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('customer_name')->disabled(),
                TextInput::make('customer_email')->email()->disabled(),
                \Filament\Forms\Components\KeyValue::make('input_data')
                    ->label('Input Pelanggan (ID Sub-Kriteria Terpilih)')
                    ->disabled()
                    ->columnSpanFull(),
                \Filament\Forms\Components\Repeater::make('results')
                    ->relationship()
                    ->schema([
                        \Filament\Forms\Components\Select::make('nail_art_design_id')
                            ->relationship('nailArtDesign', 'name')
                            ->disabled(),
                        TextInput::make('score')->numeric()->disabled(),
                        TextInput::make('rank')->numeric()->disabled(),
                    ])
                    ->columns(3)
                    ->columnSpanFull()
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('customer_name')
            ->columns([
                TextColumn::make('customer_name')
                    ->searchable(),
                TextColumn::make('customer_email')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageConsultations::route('/'),
        ];
    }
}
