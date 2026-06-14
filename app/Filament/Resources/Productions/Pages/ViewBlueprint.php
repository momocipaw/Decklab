<?php

namespace App\Filament\Resources\Productions\Pages;

use App\Filament\Resources\Productions\ProductionResource;
use App\Models\Order;
use Filament\Resources\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class ViewBlueprint extends Page
{
    protected static string $resource = ProductionResource::class;

    public int $recordId;

    public function getView(): string
    {
        return 'filament.pages.view-blueprint';
    }

    public function getTitle(): string
    {
        return 'Build Blueprint';
    }

    public function mount(int|string $record): void
    {
        $this->recordId = (int) $record;
    }

    /**
     * Pass order data to the Blade view.
     * Eager-loads items → customization (from item_customizations table).
     */
    protected function getViewData(): array
    {
        return [
            'order' => Order::with('items.customization')->findOrFail($this->recordId),
        ];
    }

    /**
     * Header actions — contextual buttons based on order status.
     */
    protected function getHeaderActions(): array
    {
        $order = Order::find($this->recordId);
        if (!$order) return [];

        $actions = [];

        // Back to list
        $actions[] = Action::make('backToList')
            ->label('Kembali')
            ->icon('heroicon-o-arrow-left')
            ->color('gray')
            ->url(ProductionResource::getUrl());

        // Contextual progress buttons based on current status
        match ($order->status) {
            'pending', 'confirmed' => $actions[] = Action::make('startProduction')
                ->label('Mulai Produksi')
                ->icon('heroicon-o-play')
                ->color('primary')
                ->requiresConfirmation()
                ->modalHeading('Mulai Produksi?')
                ->modalDescription('Status pesanan akan diubah menjadi "Dalam Produksi".')
                ->action(fn () => $this->updateStatus('in_production', 'Produksi dimulai')),

            'in_production' => $actions[] = Action::make('markQualityCheck')
                ->label('Selesai Produksi → QC')
                ->icon('heroicon-o-check-badge')
                ->color('info')
                ->requiresConfirmation()
                ->modalHeading('Item Selesai Diproduksi?')
                ->modalDescription('Status pesanan akan diubah menjadi "Quality Check".')
                ->action(fn () => $this->updateStatus('quality_check', 'Quality Check dimulai')),

            'quality_check' => $actions[] = Action::make('markPacking')
                ->label('QC Lolos → Packing')
                ->icon('heroicon-o-archive-box')
                ->color('info')
                ->requiresConfirmation()
                ->modalHeading('QC Lolos?')
                ->modalDescription('Status pesanan akan diubah menjadi "Packing".')
                ->action(fn () => $this->updateStatus('packing', 'Proses packing dimulai')),

            'packing' => $actions[] = Action::make('markShipped')
                ->label('Kirim Pesanan')
                ->icon('heroicon-o-truck')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Pesanan Dikirim?')
                ->modalDescription('Status pesanan akan diubah menjadi "Dikirim".')
                ->action(fn () => $this->updateStatus('shipped', 'Pesanan telah dikirim')),

            'shipped' => $actions[] = Action::make('markDelivered')
                ->label('Tandai Selesai')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Pesanan Sudah Diterima?')
                ->modalDescription('Status pesanan akan diubah menjadi "Selesai".')
                ->action(fn () => $this->updateStatus('delivered', 'Pesanan selesai')),

            default => null,
        };

        return array_filter($actions);
    }

    /**
     * Update the order status and notify.
     */
    public function updateStatus(string $newStatus, string $message): void
    {
        $order = Order::with('items')->findOrFail($this->recordId);

        // Decrement stock when production starts
        if ($newStatus === 'in_production' && $order->status !== 'in_production') {
            \Illuminate\Support\Facades\DB::transaction(function () use ($order) {
                foreach ($order->items as $item) {
                    $product = $item->product;
                    if ($product && isset($product->stock)) {
                        $newStock = max(0, $product->stock - $item->quantity);
                        $product->update(['stock' => $newStock]);
                    }
                }
            });
        }

        $order->update(['status' => $newStatus]);

        Notification::make()
            ->title($message)
            ->body("Pesanan #{$order->order_number} → " . ucfirst(str_replace('_', ' ', $newStatus)))
            ->success()
            ->send();

        // Redirect to refresh the page state
        $this->redirect(ProductionResource::getUrl('blueprint', ['record' => $this->recordId]));
    }

    public function getBreadcrumbs(): array
    {
        $order = Order::find($this->recordId);

        return [
            ProductionResource::getUrl() => 'Productions',
            '#' => 'Blueprint #' . ($order?->order_number ?? $this->recordId),
        ];
    }
}
