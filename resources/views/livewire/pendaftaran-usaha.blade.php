<div class="py-16 bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 max-w-3xl">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="bg-gov-blue p-8 text-center text-white">
                <h2 class="text-3xl font-extrabold mb-2">Portal Pendaftaran UMKM Mandiri</h2>
                <p class="text-blue-100">Birokrasi digital yang cepat, transparan, dan terintegrasi.</p>
            </div>

            <div class="p-8">
                @if($isSuccess)
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-6 rounded-xl mb-6 text-center">
                        <svg class="w-12 h-12 mx-auto mb-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h3 class="text-xl font-bold mb-2">Pendaftaran Berhasil!</h3>
                        <p class="text-sm">Data usaha Anda telah masuk ke dalam antrean sistem kami. Tim verifikasi admin akan segera meninjau permohonan Anda. Pastikan untuk selalu melengkapi berkas jika diminta.</p>
                        <button wire:click="$set('isSuccess', false)" class="mt-6 bg-emerald-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-emerald-700 transition">Daftar Usaha Lain</button>
                    </div>
                @else
                    <form wire:submit.prevent="submit" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2 @error('nik') text-red-600 @enderror">Nomor Induk Kependudukan (NIK) <span class="text-red-500">*</span></label>
                                <input type="text" wire:model="nik" class="@error('nik') !border-red-500 !ring-red-500 bg-red-50 @enderror" placeholder="16 Digit NIK">
                                @error('nik') <p class="text-red-500 text-xs mt-1.5 font-semibold flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2 @error('owner_name') text-red-600 @enderror">Nama Lengkap Pemilik <span class="text-red-500">*</span></label>
                                <input type="text" wire:model="owner_name" class="@error('owner_name') !border-red-500 !ring-red-500 bg-red-50 @enderror" placeholder="Sesuai KTP">
                                @error('owner_name') <p class="text-red-500 text-xs mt-1.5 font-semibold flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2 @error('name') text-red-600 @enderror">Nama Usaha / Merek <span class="text-red-500">*</span></label>
                                <input type="text" wire:model="name" class="@error('name') !border-red-500 !ring-red-500 bg-red-50 @enderror" placeholder="Contoh: Kopi Sumba Murni">
                                @error('name') <p class="text-red-500 text-xs mt-1.5 font-semibold flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2 @error('business_sector_id') text-red-600 @enderror">Sektor Usaha <span class="text-red-500">*</span></label>
                                <select wire:model="business_sector_id" class="@error('business_sector_id') !border-red-500 !ring-red-500 bg-red-50 @enderror">
                                    <option value="">-- Pilih Sektor --</option>
                                    @foreach($sectors as $sector)
                                        <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                                    @endforeach
                                </select>
                                @error('business_sector_id') <p class="text-red-500 text-xs mt-1.5 font-semibold flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 @error('phone') text-red-600 @enderror">Nomor Telepon / WhatsApp <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="phone" class="@error('phone') !border-red-500 !ring-red-500 bg-red-50 @enderror" placeholder="0812xxxxxx">
                            @error('phone') <p class="text-red-500 text-xs mt-1.5 font-semibold flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 @error('address') text-red-600 @enderror">Alamat Lengkap Operasional <span class="text-red-500">*</span></label>
                            <textarea wire:model="address" rows="3" class="@error('address') !border-red-500 !ring-red-500 bg-red-50 @enderror" placeholder="Nama jalan, desa, kecamatan..."></textarea>
                            @error('address') <p class="text-red-500 text-xs mt-1.5 font-semibold flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p> @enderror
                        </div>

                        <div class="pt-4 border-t border-slate-200">
                            <button type="submit" class="w-full bg-gov-blue text-white font-bold text-lg py-3 rounded-lg shadow-md hover:bg-blue-800 transition flex justify-center items-center space-x-2">
                                <span wire:loading.remove>Kirim Pendaftaran</span>
                                <span wire:loading>Memproses...</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>