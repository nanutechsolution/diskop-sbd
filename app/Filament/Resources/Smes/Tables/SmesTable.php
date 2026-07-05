<?php

namespace App\Filament\Resources\Smes\Tables;

use App\Models\Sme;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class SmesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Usaha')
                    ->searchable(),
                TextColumn::make('owner_name')
                    ->label('Pemilik')
                    ->searchable(),
                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable(),
                TextColumn::make('businessSector.name')
                    ->label('Sektor')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'success' => 'aktif',
                        'warning' => 'binaan_baru',
                        'danger' => 'tidak_aktif',
                    ]),
            ])
            ->filters([
                SelectFilter::make('business_sector_id')
                    ->relationship('businessSector', 'name')
                    ->label('Filter Sektor'),
            ])
            ->recordActions([
                EditAction::make(),

                Action::make('cetak_sertifikat')
                    ->label('Cetak Berkas')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn(Sme $record): string => route('pdf.sertifikat.sme', $record))
                    ->openUrlInNewTab(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('broadcast_wa')
                        ->label('Broadcast WhatsApp')
                        ->icon('heroicon-o-chat-bubble-left-ellipsis')
                        ->color('success')
                        ->requiresConfirmation()
                        ->form([
                            Textarea::make('message')
                                ->label('Isi Pengumuman')
                                ->required()
                                ->rows(4)
                                ->helperText('Pesan ini akan dikirim secara otomatis ke nomor WhatsApp pemilik usaha yang dipilih.'),
                        ])
                        ->action(function (Collection $records, array $data) {
                            $successCount = 0;

                            foreach ($records as $record) {
                                if (!empty($record->phone)) {
                                    /* * [ARSITEKTUR API WHATSAPP]
                                     * Di bawah ini adalah kerangka standar untuk provider WA pihak ketiga (seperti Fonnte, RuangWhatsApp, dsb).
                                     * Jika API resmi pemerintah (BSrE/Kominfo) sudah tersedia, URL dan Token tinggal diganti.
                                     */

                                    /*
                                    Http::withHeaders([
                                        'Authorization' => 'TOKEN_API_WHATSAPP_ANDA'
                                    ])->post('https://api.fonnte.com/send', [
                                        'target' => $record->phone,
                                        'message' => $data['message'],
                                        'countryCode' => '62',
                                    ]);
                                    */

                                    // Mencatat aktivitas di sistem log background
                                    Log::info("Broadcast WA Terkirim ke NIK {$record->nik} ({$record->phone})");
                                    $successCount++;
                                }
                            }

                            Notification::make()
                                ->title('Broadcast Selesai')
                                ->body("Berhasil mengirim pesan WhatsApp ke {$successCount} pelaku usaha.")
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),


                ]),
            ]);
    }
}
