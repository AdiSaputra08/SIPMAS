<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Surat</title>
    <style>
        /* --- RESET & BASIC --- */
        @page { size: A4; margin: 0; }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            color: #000;
            margin: 0;
            padding: 0;
            background-color: #eee;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            padding: 15mm 20mm; /* Margin Kertas: Atas/Bawah 15mm, Kiri/Kanan 20mm */
            margin: 10mm auto;
            background: white;
            position: relative;
            box-sizing: border-box;
        }

        /* --- KOP SURAT (METODE FLEXBOX PENYEIMBANG) --- */
        .kop-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            margin-bottom: 5px;
        }

        /* Kolom Kiri (Logo) */
        .kop-kiri {
            width: 100px; /* Lebar area logo */
            text-align: left;
        }
        .kop-kiri img {
            width: 90px; /* Ukuran Logo */
            height: auto;
        }

        /* Kolom Tengah (Teks) */
        .kop-tengah {
            flex: 1; /* Memakan sisa ruang */
            text-align: center;
            line-height: 1.1; /* Jarak antar baris di kop */
        }
        .kop-tengah h3 { margin: 0; font-size: 14pt; font-weight: normal; text-transform: uppercase; }
        .kop-tengah h2 { margin: 2px 0; font-size: 16pt; font-weight: bold; text-transform: uppercase; }
        .kop-tengah p { margin: 0; font-size: 10pt; font-style: italic; }

        /* Kolom Kanan (Penyeimbang - Kosong) */
        .kop-kanan {
            width: 100px; /* Lebar harus sama dengan kop-kiri agar teks di tengah persis */
        }

        /* GARIS PEMISAH */
        .garis-kop {
            border-bottom: 4px double #000; /* Garis ganda tebal */
            width: 100%;
            margin-bottom: 20px;
        }

        /* --- JUDUL SURAT --- */
        .judul { text-align: center; margin-bottom: 20px; }
        .judul u { font-size: 14pt; font-weight: bold; text-transform: uppercase; display: block; margin-bottom: 2px; }
        .judul span { font-size: 12pt; }

        /* --- ISI SURAT --- */
        .isi-surat { text-align: justify; line-height: 1.5; }
        
        .biodata {
            margin-left: 10px; margin-top: 10px; margin-bottom: 10px;
            width: 100%; border-collapse: collapse;
        }
        .biodata td { vertical-align: top; padding: 2px 0; font-size: 12pt; }
        .label-col { width: 160px; }
        .sep-col { width: 15px; text-align: center; }

        /* --- TANDA TANGAN --- */
        .ttd {
            float: right;
            text-align: center;
            width: 250px;
            margin-top: 30px;
        }
        .ttd .jabatan { height: 70px; } /* Ruang Tanda Tangan */
        .ttd .nama { font-weight: bold; text-decoration: underline; text-transform: uppercase; }

        /* --- MODE CETAK --- */
        .no-print { position: fixed; top: 20px; right: 20px; z-index: 9999; }
        .btn {
            background-color: #333; color: white; padding: 10px 15px;
            text-decoration: none; border-radius: 5px; font-family: Arial; font-size: 12px; margin-left: 5px; border:none; cursor: pointer;
        }

        @media print {
            body { background-color: white; }
            .page { margin: 0; padding: 15mm 20mm; box-shadow: none; border: none; width: 100%; }
            .no-print { display: none; }
            @page { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print">
        <button onclick="window.print()" class="btn" style="background: #28a745;">🖨 Cetak / Simpan PDF</button>
        <button onclick="window.close()" class="btn" style="background: #dc3545;">Tutup</button>
    </div>

    <div class="page">
        
        <div class="kop-container">
            <div class="kop-kiri">
                <img src="assets/images/logo.png" alt="Logo" onerror="this.style.display='none'">
            </div>

            <div class="kop-tengah">
                <h3>PEMERINTAH KABUPATEN MUARO JAMBI</h3>
                <h3>KECAMATAN JAMBI LUAR KOTA</h3>
                <h2>PEMERINTAH DESA SIMPANG SUNGAI DUREN</h2>
                <p>Alamat: Jl. Jambi - Ma. Bulian KM 17, Simpang Sungai Duren, Kode Pos: 36361</p>
            </div>

            <div class="kop-kanan"></div>
        </div>

        <div class="garis-kop"></div>

        <div class="judul">
            <u><?= strtoupper($detail->nama_layanan) ?></u>
            <span>Nomor : <?= $detail->nomor_surat_resmi ?? '___ / ___ / ___ / ____' ?></span>
        </div>

        <div class="isi-surat">
            <p>Yang bertanda tangan di bawah ini Kepala Desa Simpang Sungai Duren, Kecamatan Jambi Luar Kota, Kabupaten Muaro Jambi, dengan ini menerangkan bahwa:</p>

            <?php $info = json_decode($detail->data_pengaju, true); ?>

            <table class="biodata">
                <tr>
                    <td class="label-col">Nama Lengkap</td> <td class="sep-col">:</td>
                    <td><strong><?= strtoupper($detail->nama_lengkap) ?></strong></td>
                </tr>
                <tr>
                    <td class="label-col">NIK</td> <td class="sep-col">:</td>
                    <td><?= $detail->nik ?? '-' ?></td>
                </tr>
                <tr>
                    <td class="label-col">Jenis Kelamin</td> <td class="sep-col">:</td>
                    <td>Laki-laki / Perempuan</td> 
                </tr>
                <tr>
                    <td class="label-col">Agama</td> <td class="sep-col">:</td>
                    <td>Islam</td> 
                </tr>
                <tr>
                    <td class="label-col">Pekerjaan</td> <td class="sep-col">:</td>
                    <td>Wiraswasta / Pelajar / Mahasiswa</td>
                </tr>
                <tr>
                    <td class="label-col">Alamat</td> <td class="sep-col">:</td>
                    <td><?= $detail->alamat ?></td>
                </tr>
                <tr>
                    <td class="label-col" style="padding-top: 5px;">Keperluan</td>
                    <td class="sep-col" style="padding-top: 5px;">:</td>
                    <td style="padding-top: 5px;"><strong><?= $info['keperluan'] ?? '-' ?></strong></td>
                </tr>
            </table>

            <div style="margin-top: 10px; text-align: justify;">
                <?php 
                    switch ($detail->kode_surat) {
                        case 'SKU': 
                            echo "<p>Benar nama tersebut di atas adalah penduduk asli Desa Simpang Sungai Duren dan berdasarkan pengamatan kami yang bersangkutan benar-benar <strong>memiliki usaha</strong> yang berlokasi di wilayah Desa kami.</p>";
                            break;
                        case 'SKD':
                            echo "<p>Benar nama tersebut di atas adalah penduduk asli dan <strong>berdomisili / bertempat tinggal</strong> di Desa Simpang Sungai Duren, Kecamatan Jambi Luar Kota, Kabupaten Muaro Jambi.</p>";
                            break;
                        case 'SKCK': 
                            echo "<p>Orang tersebut di atas adalah benar-benar warga kami dan sepanjang pengetahuan kami selama bermasyarakat <strong>berkelakuan baik</strong>, tidak pernah tersangkut perkara Pidana/Perdata.</p>";
                            break;
                        case 'SKTM': 
                            echo "<p>Bahwa nama tersebut di atas adalah benar warga Desa Simpang Sungai Duren yang tergolong dalam keluarga <strong>TIDAK MAMPU / MISKIN</strong>. Surat ini diberikan untuk keperluan: <strong>" . ($info['keperluan'] ?? '-') . "</strong>.</p>";
                            break;

                        case 'LHR':
                            echo "<p>Menerangkan bahwa telah lahir seorang anak di Desa Simpang Sungai Duren dari orang tua tersebut di atas. Surat ini dibuat untuk kelengkapan administrasi Kependudukan/Akte Kelahiran.</p>";
                            break;

                        case 'KMT':
                            echo "<p>Menerangkan bahwa warga dengan nama tersebut di atas telah <strong>MENINGGAL DUNIA</strong> di Desa Simpang Sungai Duren. Surat ini diberikan sebagai bukti kematian untuk pengurusan administrasi.</p>";
                            break;

                        case 'NIKAH':
                            echo "<p>Orang tersebut di atas adalah benar warga kami yang berstatus <strong>Belum Menikah / Janda / Duda</strong> dan akan melangsungkan pernikahan. Surat ini berlaku sebagai pengantar ke KUA setempat.</p>";
                            break;

                        case 'IZIN':
                            echo "<p>Memberikan izin keramaian kepada yang bersangkutan untuk mengadakan acara di wilayah Desa Simpang Sungai Duren, dengan catatan tetap menjaga ketertiban dan keamanan lingkungan.</p>";
                            break;
                        default: 
                            echo "<p>Benar nama tersebut di atas adalah penduduk asli / berdomisili di Desa Simpang Sungai Duren, Kecamatan Jambi Luar Kota, Kabupaten Muaro Jambi.</p>";
                            break;
                    }
                ?>
                
                <p>Surat keterangan ini diberikan untuk keperluan: <strong><?= $info['keperluan'] ?? '................' ?></strong>.</p>
            </div>

            <?php if(!empty($info['keterangan'])): ?>
                <p>Keterangan Tambahan: <?= $info['keterangan'] ?></p>
            <?php endif; ?>

            <p>Demikian surat keterangan ini kami buat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
        </div>

        <div class="ttd">
            <p style="margin-bottom: 5px; line-height: 1.5;">
                Simpang Sungai Duren,<br>
                <?= date('d F Y', strtotime($detail->tgl_surat ?? 'now')) ?>
            </p>
            <p style="margin-top: 0; margin-bottom: 0;">Kepala Desa</p>
            <div style="position: relative; height: 100px; width: 100%; display: flex; align-items: center; justify-content: center;">
                <img src="assets/images/ttd.png" 
                     alt="Tanda Tangan" 
                     style="width: 180px; height: auto; display: block;"
                     onerror="this.style.display='none';"> 
                     </div>
            <p class="nama" style="margin-top: 0;">YUSNARDI</p>
        </div>

    </div>

</body>
</html>