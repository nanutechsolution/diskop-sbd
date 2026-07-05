<?php

namespace App\Livewire;

use App\Models\BusinessSector;
use App\Models\Sme;
use Livewire\Component;

class PendaftaranUsaha extends Component
{
    public $name;
    public $owner_name;
    public $nik;
    public $phone;
    public $address;
    public $business_sector_id;

    public $isSuccess = false;

    protected $rules = [
        'name' => 'required|min:3|max:150',
        'owner_name' => 'required|min:3|max:100',
        'nik' => 'required|numeric|digits:16|unique:smes,nik',
        'phone' => 'required|max:20',
        'address' => 'required',
        'business_sector_id' => 'required|exists:business_sectors,id',
    ];

    // Menerapkan lokalisasi (Bahasa Indonesia) langsung di dalam komponen
    // Ini adalah best practice untuk memastikan tidak ada ketergantungan pada file lang eksternal
    protected $messages = [
        'name.required' => 'Nama Usaha / Merek wajib diisi.',
        'name.min' => 'Nama Usaha minimal terdiri dari 3 karakter.',
        'owner_name.required' => 'Nama Lengkap Pemilik wajib diisi.',
        'owner_name.min' => 'Nama Lengkap Pemilik minimal 3 karakter.',
        'nik.required' => 'Nomor Induk Kependudukan (NIK) wajib diisi.',
        'nik.numeric' => 'NIK hanya boleh berisi angka.',
        'nik.digits' => 'Format NIK tidak valid. Harus tepat 16 digit angka.',
        'nik.unique' => 'NIK ini sudah terdaftar dalam sistem pendataan kami.',
        'phone.required' => 'Nomor Telepon / WhatsApp wajib diisi untuk koordinasi.',
        'address.required' => 'Alamat lengkap operasional wajib diisi.',
        'business_sector_id.required' => 'Silakan pilih salah satu Sektor Usaha.',
        'business_sector_id.exists' => 'Pilihan Sektor Usaha tidak valid di dalam sistem.',
    ];

    public function submit()
    {
        $this->validate();

        Sme::create([
            'name' => $this->name,
            'owner_name' => $this->owner_name,
            'nik' => $this->nik,
            'phone' => $this->phone,
            'address' => $this->address,
            'business_sector_id' => $this->business_sector_id,
            'status' => 'binaan_baru', 
        ]);

        $this->isSuccess = true;
        $this->reset(['name', 'owner_name', 'nik', 'phone', 'address', 'business_sector_id']);
    }

    public function render()
    {
        return view('livewire.pendaftaran-usaha', [
            'sectors' => BusinessSector::all()
        ])->extends('layouts.public')->section('content');
    }
}