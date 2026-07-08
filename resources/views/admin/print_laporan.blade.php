<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Laporan</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            font-size: 10px;
            line-height: 1.4;
        }
        .header { 
            text-align: center; 
            border-bottom: 2px solid #1e3a8a; 
            padding-bottom: 10px; 
            margin-bottom: 15px; 
        }
        .header h1 { 
            color: #1e3a8a; 
            margin: 0; 
            font-size: 16px;
        }
        .header p { 
            margin: 2px 0; 
            color: #666; 
            font-size: 9px;
        }
        .title { 
            text-align: center; 
            font-size: 14px; 
            font-weight: bold; 
            margin: 15px 0; 
        }
        .content { 
            margin: 10px 0; 
        }
        .content p { 
            line-height: 1.6; 
            font-size: 10px;
        }
        .table-info { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 10px 0; 
            font-size: 9px;
        }
        .table-info td { 
            padding: 5px 8px; 
            border: 1px solid #ddd; 
        }
        .table-info .label { 
            background: #f3f4f6; 
            font-weight: bold; 
            width: 30%; 
        }
        .foto-container { 
            margin: 10px 0; 
            text-align: center; 
        }
        .foto-container img { 
            max-width: 200px; 
            max-height: 200px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
        }
        .ttd { 
            margin-top: 30px; 
            display: flex; 
            justify-content: space-between; 
        }
        .ttd div { 
            text-align: center; 
        }
        .ttd .line { 
            margin-top: 30px; 
            border-top: 1px solid #000; 
            width: 180px; 
            display: inline-block; 
        }
        .ttd .label-ttd { 
            margin-top: 3px; 
            font-size: 9px; 
        }
        .footer { 
            margin-top: 20px; 
            text-align: center; 
            font-size: 8px; 
            color: #999;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 9px;
        }
        .status-verified { background: #d1fae5; color: #065f46; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-menunggu_pengambilan { background: #dbeafe; color: #1e40af; }
        .status-ditolak { background: #fee2e2; color: #991b1b; }
        .status-closed { background: #e5e7eb; color: #374151; }
    </style>
</head>
<body>
    <div class="header">
        <h1>POLITEKNIK NEGERI BENGKALIS</h1>
        <p>Jl. Bathin Alam, Desa Sungai Alam, Kecamatan Bengkalis</p>
        <p>Kabupaten Bengkalis, Provinsi Riau - Indonesia 28712</p>
    </div>

    <div class="title">
        DETAIL LAPORAN BARANG HILANG / DITEMUKAN
    </div>

    <div class="content">
        <table class="table-info">
            <tr>
                <td class="label">No Laporan</td>
                <td>{{ $laporan->no_laporan ?? '#' . $laporan->laporan_id }}</td>
            </tr>
            <tr>
                <td class="label">Nama Barang</td>
                <td>{{ $laporan->nama_barang }}</td>
            </tr>
            <tr>
                <td class="label">Kategori</td>
                <td>{{ $laporan->nama_kategori ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Lokasi</td>
                <td>{{ $laporan->nama_lokasi ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Kejadian</td>
                <td>{{ \Carbon\Carbon::parse($laporan->tanggal_kejadian)->format('d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Laporan</td>
                <td>{{ \Carbon\Carbon::parse($laporan->created_at)->format('d F Y H:i') }}</td>
            </tr>
            <tr>
                <td class="label">Tipe Laporan</td>
                <td>{{ $laporan->tipe_laporan == 'hilang' ? 'Hilang' : 'Ditemukan' }}</td>
            </tr>
            <tr>
                <td class="label">Status</td>
                <td>
                    <span class="status-badge status-{{ $laporan->status }}">
                        {{ ucfirst(str_replace('_', ' ', $laporan->status)) }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="label">Nama Pelapor</td>
                <td>{{ $laporan->nama_pelapor ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Nomor HP</td>
                <td>{{ $laporan->nomor_hp ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">NIM / NIP</td>
                <td>{{ $laporan->nim_nip ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Deskripsi</td>
                <td>{{ $laporan->deskripsi ?? 'Tidak ada deskripsi' }}</td>
            </tr>
            @if($laporan->catatan_admin)
            <tr>
                <td class="label">Catatan Admin</td>
                <td>{{ $laporan->catatan_admin }}</td>
            </tr>
            @endif
        </table>

        @if($laporan->foto_barang)
        <div class="foto-container">
            <p style="font-size: 9px; font-weight: bold; margin-bottom: 5px;">Foto Barang</p>
            <img src="{{ asset('storage/' . explode('|', $laporan->foto_barang)[0]) }}" alt="Foto Barang">
        </div>
        @endif

        <div class="ttd">
            <div>
                <p style="font-size: 10px; margin-bottom: 5px;">Mengetahui,</p>
                <p style="font-size: 10px; margin: 0;">Kepala Satuan Pengamanan</p>
                <div class="line"></div>
                <p class="label-ttd">(_______________________)</p>
            </div>
            <div>
                <p style="font-size: 10px; margin-bottom: 5px;">Yang Melaporkan,</p>
                <p style="font-size: 10px; margin: 0;">{{ $laporan->nama_pelapor ?? '' }}</p>
                <div class="line"></div>
                <p class="label-ttd">(_______________________)</p>
            </div>
        </div>
    </div>

    <div class="footer">
        Dokumen ini dicetak dari Sistem Lost & Found - Politeknik Negeri Bengkalis
        <br>Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}
    </div>
</body>
</html>