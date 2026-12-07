<?php

namespace App\Filament\Resources\Houses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class HousesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
                    ->label('Thumbnail'), 

                TextColumn::make('name')
                    ->label('Nama Properti')
                    ->searchable()
                    ->limit(30)
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable(),

                TextColumn::make('city.name')
                    ->label('Kota')
                    ->sortable(),

                // 1. Tambahan Kolom Harga
                TextColumn::make('price') // Sesuaikan dengan nama kolom harga di database Anda
                    ->label('Harga')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                // 2. Tambahan Kolom Status dengan Badge Warna
                TextColumn::make('status') // Sesuaikan dengan nama kolom status di database Anda
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active', 'aktif' => 'success',
                        'pending' => 'warning',
                        'sold', 'terjual', 'rented', 'disewa' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active', 'aktif' => 'Aktif',
                        'pending' => 'Pending',
                        'sold', 'terjual' => 'Terjual',
                        'rented', 'disewa' => 'Disewa',
                        default => ucfirst($state),
                    }),

                TextColumn::make('views')
                    ->label('Dilihat')
                    ->numeric()
                    ->alignCenter()
                    ->icon('heroicon-o-eye')
                    ->sortable(),
            ])
            ->filters([
                // Filter tambahan berdasarkan status (opsional, mempermudah agen)
                SelectFilter::make('status')
                    ->label('Status Properti')
                    ->options([
                        'active' => 'Aktif',
                        'pending' => 'Pending',
                        'sold' => 'Terjual',
                        'rented' => 'Disewa',
                    ]),

                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                ViewAction::make(),
                // 3. Tambahan Aksi Hapus per Baris
                DeleteAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}