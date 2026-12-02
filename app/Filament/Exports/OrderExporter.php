<?php

namespace App\Filament\Exports;

use App\Models\Order;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class OrderExporter extends Exporter
{
    protected static ?string $model = Order::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('reference'),
            ExportColumn::make('customer_name')
                ->state(fn (Order $record) => filled($record->anonymized_at) ? '[anonymized]' : $record->customer_name),
            ExportColumn::make('customer_phone')
                ->state(fn (Order $record) => filled($record->anonymized_at) ? '[anonymized]' : $record->customer_phone),
            ExportColumn::make('status'),
            ExportColumn::make('total_aed'),
            ExportColumn::make('locale'),
            ExportColumn::make('source_qr_slug'),
            ExportColumn::make('consent_given'),
            ExportColumn::make('consent_version'),
            ExportColumn::make('created_at'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): ?string
    {
        $body = 'Your order export has completed and is ready for download.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' '.trans_choice('1 row|'.$failedRowsCount.' rows', $failedRowsCount).' failed to export.';
        }

        return $body;
    }
}
