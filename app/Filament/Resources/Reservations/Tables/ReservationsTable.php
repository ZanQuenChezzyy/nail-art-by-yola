<?php

namespace App\Filament\Resources\Reservations\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('design.image_path')
                    ->label('Preview')
                    ->circular()
                    ->defaultImageUrl('https://ui-avatars.com/api/?name=NA&color=7F9CF5&background=EBF4FF'),

                TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn($record) => $record->customer_email)
                    ->icon('heroicon-m-user'),

                TextColumn::make('customer_phone')
                    ->searchable()
                    ->label('WhatsApp')
                    ->icon('heroicon-m-phone')
                    ->copyable()
                    ->copyMessage('Nomor disalin!')
                    ->color('success'),

                TextColumn::make('design.name')
                    ->label('Desain Pilihan')
                    ->sortable()
                    ->badge()
                    ->color('pink')
                    ->icon('heroicon-m-sparkles'),

                TextColumn::make('reservation_date')
                    ->label('Tanggal & Jam')
                    ->date('d M Y')
                    ->sortable()
                    ->description(fn($record) => \Carbon\Carbon::parse($record->reservation_time)->format('H:i'))
                    ->icon('heroicon-m-calendar-days'),

                TextColumn::make('status')
                    ->badge()
                    ->label('Status')
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->icon(fn(string $state): string => match ($state) {
                        'pending' => 'heroicon-m-clock',
                        'confirmed' => 'heroicon-m-check-circle',
                        'cancelled' => 'heroicon-m-x-circle',
                        default => 'heroicon-m-question-mark-circle',
                    }),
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
                Action::make('confirm')
                    ->label('Setujui')
                    ->icon('heroicon-m-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Setujui Reservasi')
                    ->modalDescription('Apakah Anda yakin ingin menyetujui reservasi ini? Pesan WhatsApp akan dikirim ke pelanggan.')
                    ->action(fn($record) => $record->update(['status' => 'confirmed']))
                    ->visible(fn($record) => $record->status === 'pending'),

                Action::make('cancel')
                    ->label('Batalkan')
                    ->icon('heroicon-m-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Batalkan Reservasi')
                    ->modalDescription('Apakah Anda yakin ingin membatalkan reservasi ini? Pesan WhatsApp pembatalan akan dikirim ke pelanggan.')
                    ->action(fn($record) => $record->update(['status' => 'cancelled']))
                    ->visible(fn($record) => $record->status !== 'cancelled'),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
