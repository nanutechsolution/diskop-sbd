<?php

namespace App\Filament\Exports;

use App\Models\Sme;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class SmeExporter extends Exporter
{
    protected static ?string $model = Sme::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID Sistem'),
            ExportColumn::make('nik')->label('NIK Pemilik'),
            ExportColumn::make('owner_name')->label('Nama Lengkap Pemilik'),
            ExportColumn::make('name')->label('Nama Usaha / Merek'),
            ExportColumn::make('businessSector.name')->label('Kategori Sektor'),
            ExportColumn::make('phone')->label('Nomor Telepon'),
            ExportColumn::make('address')->label('Alamat Operasional'),
            ExportColumn::make('status')->label('Status Binaan'),
            ExportColumn::make('created_at')->label('Tanggal Terdaftar'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Laporan Eksekutif Data UKM Anda telah selesai diproses dan siap diunduh (Excel/CSV).';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' Terdapat ' . number_format($failedRowsCount) . ' baris data yang gagal diekspor akibat anomali.';
        }

        return $body;
    }
}
