<?php

namespace App\Filament\Resources\Showcases\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class ShowcasesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('')
                    ->size(64)
                    ->disk('public'),

                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('uploader_name')
                    ->label('Pengirim')
                    ->searchable(['submitted_by'])
                    ->placeholder('—'),

                IconColumn::make('is_approved')
                    ->label('Approved')
                    ->boolean(),

                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),

                TextColumn::make('likes')
                    ->label('Likes')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('created_at')
                    ->label('Diupload')
                    ->since()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                TernaryFilter::make('is_approved')
                    ->label('Status Approval'),
                TernaryFilter::make('is_featured')
                    ->label('Featured'),
            ])
            ->recordActions([
                // Approve action
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approve Showcase')
                    ->modalDescription('Apakah Anda yakin ingin menyetujui showcase ini? Setelah di-approve, desain akan ditampilkan di galeri publik.')
                    ->action(function ($record) {
                        $record->update(['is_approved' => true]);
                    })
                    ->visible(fn ($record) => !$record->is_approved),

                // Reject action
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Reject & Hapus Showcase')
                    ->modalDescription('Apakah Anda yakin ingin menolak dan menghapus showcase ini? File gambar juga akan dihapus. Aksi ini tidak dapat dibatalkan.')
                    ->action(function ($record) {
                        // Delete image file
                        if ($record->image && Storage::disk('public')->exists($record->image)) {
                            Storage::disk('public')->delete($record->image);
                        }
                        $record->delete();
                    }),

                // Toggle featured
                Action::make('toggleFeatured')
                    ->label(fn ($record) => $record->is_featured ? 'Unfeature' : 'Feature')
                    ->icon('heroicon-o-star')
                    ->color('warning')
                    ->action(function ($record) {
                        $record->update(['is_featured' => !$record->is_featured]);
                    })
                    ->visible(fn ($record) => $record->is_approved),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
