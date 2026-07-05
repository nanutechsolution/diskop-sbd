<?php

namespace App\Filament\Resources\MonitoringReports\Schemas;

use App\Models\Cooperative;
use App\Models\Sme;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\MorphToSelect;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MonitoringReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Pemeriksaan')
                    ->schema([
                        MorphToSelect::make('reportable')
                            ->label('Subjek Pemeriksaan (Koperasi / UKM)')
                            ->types([
                                MorphToSelect\Type::make(Cooperative::class)
                                    ->titleAttribute('name')
                                    ->label('Koperasi'),
                                MorphToSelect\Type::make(Sme::class)
                                    ->titleAttribute('name')
                                    ->label('UKM / IKM'),
                            ])
                            ->searchable()
                            ->preload()
                            ->required(),

                        DatePicker::make('inspection_date')
                            ->label('Tanggal Inspeksi')
                            ->required()
                            ->default(now()),

                        Select::make('status')
                            ->label('Status Laporan')
                            ->options([
                                'draft' => 'Draft',
                                'terkirim' => 'Terkirim',
                                'diverifikasi' => 'Diverifikasi',
                                'tindak_lanjut' => 'Butuh Tindak Lanjut',
                            ])
                            ->required()
                            ->default('draft'),

                        // Menyisipkan ID user yang login secara aman tanpa terlihat oleh operator
                        Hidden::make('user_id')
                            ->default(fn() => auth()->id()),

                    ])->columns(2),

                Section::make('Hasil & Lampiran')
                    ->schema([
                        RichEditor::make('findings')
                            ->label('Hasil Temuan Monitoring')
                            ->required()
                            ->columnSpanFull(),

                        FileUpload::make('attachment_path')
                            ->label('Lengkapi Berkas Lampiran (Format PDF)')
                            ->directory('monitoring-reports')
                            ->acceptedFileTypes(['application/pdf'])
                            ->helperText('Wajib melampirkan berkas fisik yang telah di-scan (PDF). Sistem ini telah dipersiapkan untuk integrasi validasi tanda tangan elektronik guna menjaga otentikasi dokumen birokrasi.')
                            ->maxSize(5120) // Maksimal 5MB
                            ->columnSpanFull(),
                    ])
            ]);
    }
}
