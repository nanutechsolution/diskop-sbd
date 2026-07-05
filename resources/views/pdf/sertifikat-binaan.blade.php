<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Binaan - {{ $sme->name }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: #333;
            margin: 20px 40px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }
        .header h2 {
            margin: 5px 0 0;
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 12px;
        }
        .title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 30px;
        }
        table.content-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        table.content-table td {
            padding: 8px;
            vertical-align: top;
        }
        .col-label {
            width: 30%;
            font-weight: bold;
        }
        .col-separator {
            width: 5%;
            text-align: center;
        }
        .col-value {
            width: 65%;
        }
        .signature-section {
            width: 100%;
            margin-top: 50px;
        }
        .signature-box {
            float: right;
            width: 300px;
            text-align: center;
        }
        .signature-box p {
            margin: 0 0 70px 0;
        }
        .footer {
            position: fixed;
            bottom: -10px;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Pemerintah Kabupaten Sumba Barat Daya</h1>
        <h2>Dinas Koperasi, UKM, Perdagangan dan Perindustrian</h2>
        <p>Kompleks Perkantoran Pemerintah Daerah, Tambolaka, Nusa Tenggara Timur</p>
    </div>

    <div class="title">
        TANDA DAFTAR BINAAN UMKM
    </div>

    <p style="text-align: justify; margin-bottom: 20px;">
        Kepala Dinas Koperasi, UKM, Perdagangan dan Perindustrian Kabupaten Sumba Barat Daya, menerangkan bahwa entitas usaha di bawah ini telah terdaftar secara resmi dalam Sistem Informasi Data Terpadu:
    </p>

    <table class="content-table">
        <tr>
            <td class="col-label">Nomor Induk Kependudukan</td>
            <td class="col-separator">:</td>
            <td class="col-value">{{ $sme->nik }}</td>
        </tr>
        <tr>
            <td class="col-label">Nama Pemilik</td>
            <td class="col-separator">:</td>
            <td class="col-value">{{ $sme->owner_name }}</td>
        </tr>
        <tr>
            <td class="col-label">Nama Usaha / Merek</td>
            <td class="col-separator">:</td>
            <td class="col-value"><strong>{{ $sme->name }}</strong></td>
        </tr>
        <tr>
            <td class="col-label">Sektor Usaha</td>
            <td class="col-separator">:</td>
            <td class="col-value">{{ $sme->businessSector->name }}</td>
        </tr>
        <tr>
            <td class="col-label">Alamat Operasional</td>
            <td class="col-separator">:</td>
            <td class="col-value">{{ $sme->address }}</td>
        </tr>
        <tr>
            <td class="col-label">Nomor Telepon</td>
            <td class="col-separator">:</td>
            <td class="col-value">{{ $sme->phone }}</td>
        </tr>
        <tr>
            <td class="col-label">Status Terkini</td>
            <td class="col-separator">:</td>
            <td class="col-value" style="text-transform: capitalize;">{{ str_replace('_', ' ', $sme->status) }}</td>
        </tr>
        <tr>
            <td class="col-label">Tanggal Registrasi</td>
            <td class="col-separator">:</td>
            <td class="col-value">{{ $sme->created_at->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    <p style="text-align: justify;">
        Demikian Tanda Daftar Binaan ini diterbitkan agar dapat dipergunakan sebagaimana mestinya untuk keperluan pembinaan, pemberdayaan, dan pengembangan ekosistem usaha mikro dan kecil di wilayah Kabupaten Sumba Barat Daya.
    </p>

    <div class="signature-section">
        <div class="signature-box">
            <p>Tambolaka, {{ now()->translatedFormat('d F Y') }}<br>Kepala Dinas,</p>
            
            <div style="color: #999; font-size: 11px; margin-top: -60px; margin-bottom: 50px;">
                [ QR Code / Placeholder Tanda Tangan Elektronik ]
            </div>

            <p style="margin: 0; font-weight: bold; text-decoration: underline;">NAMA KEPALA DINAS</p>
            <p style="margin: 0;">NIP. 19700101 199503 1 001</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="footer">
        Dicetak melalui Sistem Informasi Terpadu Diskop UKM SBD. Dokumen ini sah secara sistem dan disiapkan untuk otentikasi menggunakan sertifikat Tanda Tangan Elektronik (TTE).
    </div>

</body>
</html>