<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ComplaintResource\Pages;
use App\Models\Complaint;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;

class ComplaintResource extends Resource
{
    protected static ?string $model = Complaint::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftEllipsis;

    protected static ?string $navigationLabel = 'Komplain';

    protected static ?string $modelLabel = 'Komplain';

    protected static ?string $pluralModelLabel = 'Komplain';

    public static function getNavigationGroup(): ?string
    {
        return 'Layanan & Sistem';
    }

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    /**
     * Show badge with open complaint count.
     */
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'open')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Komplain')
                ->schema([
                    TextInput::make('order_number')
                        ->label('Nomor Pesanan')
                        ->disabled(),

                    TextInput::make('subject')
                        ->label('Judul Komplain')
                        ->disabled(),

                    Textarea::make('message')
                        ->label('Pesan Pelanggan')
                        ->disabled()
                        ->rows(5)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Respons Admin')
                ->schema([
                    Select::make('status')
                        ->label('Status')
                        ->options([
                            'open'      => 'Menunggu Tinjauan',
                            'in_review' => 'Sedang Ditinjau',
                            'resolved'  => 'Terselesaikan',
                            'closed'    => 'Ditutup',
                        ])
                        ->required(),

                    Textarea::make('admin_notes')
                        ->label('Balasan / Catatan Admin')
                        ->placeholder('Tulis balasan untuk pelanggan...')
                        ->rows(5)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->width(60),

                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->searchable()
                    ->fontFamily('mono')
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('subject')
                    ->label('Judul')
                    ->searchable()
                    ->limit(45),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open'      => 'warning',
                        'in_review' => 'primary',
                        'resolved'  => 'success',
                        'closed'    => 'gray',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'open'      => 'Menunggu Tinjauan',
                        'in_review' => 'Sedang Ditinjau',
                        'resolved'  => 'Terselesaikan',
                        'closed'    => 'Ditutup',
                        default     => $state,
                    }),

                Tables\Columns\IconColumn::make('admin_notes')
                    ->label('Dibalas')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-clock')
                    ->trueColor('success')
                    ->falseColor('warning')
                    ->getStateUsing(fn ($record) => !empty($record->admin_notes)),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'open'      => 'Menunggu Tinjauan',
                        'in_review' => 'Sedang Ditinjau',
                        'resolved'  => 'Terselesaikan',
                        'closed'    => 'Ditutup',
                    ]),
            ])
            ->recordActions([
                EditAction::make()->label('Tinjau & Balas'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListComplaints::route('/'),
            'edit'   => Pages\EditComplaint::route('/{record}/edit'),
        ];
    }
}
