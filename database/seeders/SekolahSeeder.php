<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SekolahSeeder extends Seeder
{
    public function run()
    {
        $schools = [
            // SEMARANG BARAT
            ['npsn' => '20328901', 'nama' => 'SMK Texmaco Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Raya Semarang-Kendal No.KM.12, Kembangarum, Semarang Barat', 'desa_id' => 1, 'rw' => '01', 'rt' => '02', 'no_telp' => '0247601908', 'no_fax' => '0247601909', 'lat' => -6.9931254, 'long' => 110.3168341, 'email' => 'smktexmaco@gmail.com', 'website' => 'https://smktexmaco-smg.sch.id', 'kepala_sekolah' => 'Nur Alimah, S.Pd., M.T.', 'status' => 'swasta'],
            ['npsn' => '20328902', 'nama' => 'SMK Bina Nusantara', 'jenjang' => 'SMK', 'alamat' => 'Jl. Kemagi No. 1, Kembangarum, Semarang Barat', 'desa_id' => 1, 'rw' => '05', 'rt' => '01', 'no_telp' => '024123456', 'no_fax' => null, 'lat' => -6.980000, 'long' => 110.300000, 'email' => 'binanusantara@sch.id', 'website' => 'https://binanusantara.sch.id', 'kepala_sekolah' => 'Drs. Eka Setiawan', 'status' => 'swasta'],
            ['npsn' => '20328903', 'nama' => 'SMA Negeri 1 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Taman Menteri Supeno No.1, Randusari, Semarang Selatan', 'desa_id' => 2, 'rw' => '01', 'rt' => '01', 'no_telp' => '024762222', 'no_fax' => '024762222', 'lat' => -6.9850, 'long' => 110.3900, 'email' => 'sman1smg@sch.id', 'website' => 'https://sman1semarang.sch.id', 'kepala_sekolah' => 'Drs. Suharno, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328904', 'nama' => 'SMP Negeri 1 Semarang', 'jenjang' => 'SMP', 'alamat' => 'Jl. Gajah Mada No. 134, Sekayu, Semarang Tengah', 'desa_id' => 3, 'rw' => '02', 'rt' => '03', 'no_telp' => '024763333', 'no_fax' => null, 'lat' => -6.9700, 'long' => 110.4100, 'email' => 'smpn1smg@sch.id', 'website' => 'https://smpn1semarang.sch.id', 'kepala_sekolah' => 'Dra. Sri Winarsih, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328905', 'nama' => 'SD Negeri 01 Kembangarum', 'jenjang' => 'SD', 'alamat' => 'Jl. Kembangarum No. 45, Kembangarum, Semarang Barat', 'desa_id' => 1, 'rw' => '03', 'rt' => '01', 'no_telp' => '024765555', 'no_fax' => null, 'lat' => -6.9600, 'long' => 110.3500, 'email' => 'sd01kembangarum@sch.id', 'website' => null, 'kepala_sekolah' => 'Siti Rahayu, S.Pd.', 'status' => 'negeri'],

            // SEMARANG TIMUR
            ['npsn' => '20328906', 'nama' => 'SMA Negeri 2 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Sendangguwo Baru I No.1, Sendangguwo, Semarang Selatan', 'desa_id' => 9, 'rw' => '01', 'rt' => '02', 'no_telp' => '024764444', 'no_fax' => '024764444', 'lat' => -6.9750, 'long' => 110.4200, 'email' => 'sman2smg@sch.id', 'website' => 'https://sman2semarang.sch.id', 'kepala_sekolah' => 'Drs. Bambang Sutrisno, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328907', 'nama' => 'SMK Negeri 1 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Pemuda No. 139, Sekayu, Semarang Tengah', 'desa_id' => 9, 'rw' => '02', 'rt' => '03', 'no_telp' => '024766666', 'no_fax' => '024766666', 'lat' => -6.9800, 'long' => 110.4300, 'email' => 'smkn1smg@sch.id', 'website' => 'https://smkn1semarang.sch.id', 'kepala_sekolah' => 'Drs. Irawan Gunawan, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328908', 'nama' => 'SMP Negeri 2 Semarang', 'jenjang' => 'SMP', 'alamat' => 'Jl. Karanganyar No. 12, Pandanaran, Semarang Timur', 'desa_id' => 10, 'rw' => '01', 'rt' => '01', 'no_telp' => '024767777', 'no_fax' => null, 'lat' => -6.9850, 'long' => 110.4400, 'email' => 'smpn2smg@sch.id', 'website' => 'https://smpn2semarang.sch.id', 'kepala_sekolah' => 'Dra. Hermina Susi, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328909', 'nama' => 'SD Negeri 01 Kemijen', 'jenjang' => 'SD', 'alamat' => 'Jl. Kemijen No. 23, Kemijen, Semarang Timur', 'desa_id' => 9, 'rw' => '02', 'rt' => '02', 'no_telp' => '024768888', 'no_fax' => null, 'lat' => -6.9900, 'long' => 110.4500, 'email' => 'sd01kemijen@sch.id', 'website' => null, 'kepala_sekolah' => 'Suwarno, S.Pd.', 'status' => 'negeri'],

            // SEMARANG UTARA
            ['npsn' => '20328910', 'nama' => 'SMA Negeri 3 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Pemuda No.149, Sekayu, Semarang Tengah', 'desa_id' => 17, 'rw' => '01', 'rt' => '01', 'no_telp' => '024769999', 'no_fax' => '024769999', 'lat' => -6.9500, 'long' => 110.4100, 'email' => 'sman3smg@sch.id', 'website' => 'https://sman3semarang.sch.id', 'kepala_sekolah' => 'Drs. Hardi Supriyanto, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328911', 'nama' => 'SMK Negeri 2 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Tanjung Mas No. 56, Bandarharjo, Semarang Utara', 'desa_id' => 20, 'rw' => '02', 'rt' => '03', 'no_telp' => '024760000', 'no_fax' => '024760000', 'lat' => -6.9450, 'long' => 110.4000, 'email' => 'smkn2smg@sch.id', 'website' => 'https://smkn2semarang.sch.id', 'kepala_sekolah' => 'Drs. Mulyanto, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328912', 'nama' => 'SMP Negeri 3 Semarang', 'jenjang' => 'SMP', 'alamat' => 'Jl. Bandarharjo No. 78, Bandarharjo, Semarang Utara', 'desa_id' => 17, 'rw' => '01', 'rt' => '02', 'no_telp' => '024761111', 'no_fax' => null, 'lat' => -6.9400, 'long' => 110.3900, 'email' => 'smpn3smg@sch.id', 'website' => 'https://smpn3semarang.sch.id', 'kepala_sekolah' => 'Dra. Lisda Haryanti, M.Pd.', 'status' => 'negeri'],

            // SEMARANG TENGAH
            ['npsn' => '20328913', 'nama' => 'SMA Negeri 4 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Bangunan No. 5, Karangturi, Semarang Tengah', 'desa_id' => 21, 'rw' => '01', 'rt' => '01', 'no_telp' => '024762222', 'no_fax' => '024762222', 'lat' => -6.9650, 'long' => 110.4050, 'email' => 'sman4smg@sch.id', 'website' => 'https://sman4semarang.sch.id', 'kepala_sekolah' => 'Drs. Sutrisno, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328914', 'nama' => 'SMK Negeri 3 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Brumbungan No. 34, Gajahmungkur, Semarang Tengah', 'desa_id' => 22, 'rw' => '02', 'rt' => '02', 'no_telp' => '024763333', 'no_fax' => '024763333', 'lat' => -6.9700, 'long' => 110.4100, 'email' => 'smkn3smg@sch.id', 'website' => 'https://smkn3semarang.sch.id', 'kepala_sekolah' => 'Drs. Widi Santoso, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328915', 'nama' => 'SMP Negeri 4 Semarang', 'jenjang' => 'SMP', 'alamat' => 'Jl. Jagalan No. 45, Gajahmungkur, Semarang Tengah', 'desa_id' => 23, 'rw' => '01', 'rt' => '03', 'no_telp' => '024764444', 'no_fax' => null, 'lat' => -6.9750, 'long' => 110.4150, 'email' => 'smpn4smg@sch.id', 'website' => 'https://smpn4semarang.sch.id', 'kepala_sekolah' => 'Dra. Ratna Sari, M.Pd.', 'status' => 'negeri'],

            // SEMARANG SELATAN
            ['npsn' => '20328916', 'nama' => 'SMA Negeri 5 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Pemuda No.149, Sekayu, Semarang Tengah', 'desa_id' => 25, 'rw' => '01', 'rt' => '01', 'no_telp' => '024765555', 'no_fax' => '024765555', 'lat' => -6.9900, 'long' => 110.4200, 'email' => 'sman5smg@sch.id', 'website' => 'https://sman5semarang.sch.id', 'kepala_sekolah' => 'Drs. Edi Santoso, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328917', 'nama' => 'SMK Negeri 4 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Bulustalan No. 78, Bulustalan, Semarang Selatan', 'desa_id' => 25, 'rw' => '02', 'rt' => '02', 'no_telp' => '024766666', 'no_fax' => '024766666', 'lat' => -6.9950, 'long' => 110.4250, 'email' => 'smkn4smg@sch.id', 'website' => 'https://smkn4semarang.sch.id', 'kepala_sekolah' => 'Drs. Tri Handoko, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328918', 'nama' => 'SMP Negeri 5 Semarang', 'jenjang' => 'SMP', 'alamat' => 'Jl. Randusari No. 23, Randusari, Semarang Selatan', 'desa_id' => 26, 'rw' => '01', 'rt' => '03', 'no_telp' => '024767777', 'no_fax' => null, 'lat' => -6.9850, 'long' => 110.4100, 'email' => 'smpn5smg@sch.id', 'website' => 'https://smpn5semarang.sch.id', 'kepala_sekolah' => 'Dra. Endang Retno, M.Pd.', 'status' => 'negeri'],

            // GAJAHMUNGKUR
            ['npsn' => '20328919', 'nama' => 'SMA Negeri 6 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Bendungan No. 12, Gajahmungkur, Semarang Selatan', 'desa_id' => 31, 'rw' => '01', 'rt' => '01', 'no_telp' => '024768888', 'no_fax' => '024768888', 'lat' => -7.0000, 'long' => 110.4300, 'email' => 'sman6smg@sch.id', 'website' => 'https://sman6semarang.sch.id', 'kepala_sekolah' => 'Drs. Agus Suryanto, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328920', 'nama' => 'SMK Negeri 5 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Sampangan No. 34, Sampangan, Gajahmungkur', 'desa_id' => 32, 'rw' => '02', 'rt' => '02', 'no_telp' => '024769999', 'no_fax' => '024769999', 'lat' => -7.0050, 'long' => 110.4350, 'email' => 'smkn5smg@sch.id', 'website' => 'https://smkn5semarang.sch.id', 'kepala_sekolah' => 'Drs. Yudha Surya, M.Pd.', 'status' => 'negeri'],

            // GAYAMSARI
            ['npsn' => '20328921', 'nama' => 'SMA Negeri 7 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Untung Suropati, Gayamsari, Gayamsari', 'desa_id' => 36, 'rw' => '01', 'rt' => '01', 'no_telp' => '024760000', 'no_fax' => '024760000', 'lat' => -7.0100, 'long' => 110.4400, 'email' => 'sman7smg@sch.id', 'website' => 'https://sman7semarang.sch.id', 'kepala_sekolah' => 'Drs. Haryanto, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328922', 'nama' => 'SMK Negeri 6 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Tambakrejo No. 12, Tambakrejo, Gayamsari', 'desa_id' => 40, 'rw' => '02', 'rt' => '03', 'no_telp' => '024761111', 'no_fax' => '024761111', 'lat' => -7.0150, 'long' => 110.4450, 'email' => 'smkn6smg@sch.id', 'website' => 'https://smkn6semarang.sch.id', 'kepala_sekolah' => 'Drs. Bambang Santoso, M.Pd.', 'status' => 'negeri'],

            // GENUK
            ['npsn' => '20328923', 'nama' => 'SMA Negeri 8 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Genuk Sari No. 78, Genuk Timur, Genuk', 'desa_id' => 43, 'rw' => '01', 'rt' => '01', 'no_telp' => '024762222', 'no_fax' => '024762222', 'lat' => -7.0200, 'long' => 110.4500, 'email' => 'sman8smg@sch.id', 'website' => 'https://sman8semarang.sch.id', 'kepala_sekolah' => 'Drs. Rijanto, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328924', 'nama' => 'SMK Negeri 7 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Simpang Lima No.1, Karangturi, Semarang Tengah', 'desa_id' => 44, 'rw' => '02', 'rt' => '02', 'no_telp' => '024763333', 'no_fax' => '024763333', 'lat' => -7.0250, 'long' => 110.4550, 'email' => 'smkn7smg@sch.id', 'website' => 'https://smkn7semarang.sch.id', 'kepala_sekolah' => 'Drs. Supratman, M.Pd.', 'status' => 'negeri'],

            // PEDURUNGAN
            ['npsn' => '20328925', 'nama' => 'SMA Negeri 9 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Tlogosari No. 90, Tlogosari, Pedurungan', 'desa_id' => 49, 'rw' => '01', 'rt' => '01', 'no_telp' => '024764444', 'no_fax' => '024764444', 'lat' => -7.0300, 'long' => 110.4000, 'email' => 'sman9smg@sch.id', 'website' => 'https://sman9semarang.sch.id', 'kepala_sekolah' => 'Drs. Sumartono, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328926', 'nama' => 'SMK Negeri 8 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Pedurungan No. 56, Pedurungan, Pedurungan', 'desa_id' => 52, 'rw' => '02', 'rt' => '03', 'no_telp' => '024765555', 'no_fax' => '024765555', 'lat' => -7.0350, 'long' => 110.3950, 'email' => 'smkn8smg@sch.id', 'website' => 'https://smkn8semarang.sch.id', 'kepala_sekolah' => 'Drs. Subroto, M.Pd.', 'status' => 'negeri'],

            // TEMBALANG
            ['npsn' => '20328927', 'nama' => 'SMA Negeri 10 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Padi Raya No.16, Tembalang, Tembalang', 'desa_id' => 57, 'rw' => '01', 'rt' => '01', 'no_telp' => '024766666', 'no_fax' => '024766666', 'lat' => -7.0400, 'long' => 110.3850, 'email' => 'sman10smg@sch.id', 'website' => 'https://sman10semarang.sch.id', 'kepala_sekolah' => 'Drs. Sukardi, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328928', 'nama' => 'SMK Negeri 9 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Kedungmundu No. 12, Kedungmundu, Tembalang', 'desa_id' => 61, 'rw' => '02', 'rt' => '02', 'no_telp' => '024767777', 'no_fax' => '024767777', 'lat' => -7.0450, 'long' => 110.3800, 'email' => 'smkn9smg@sch.id', 'website' => 'https://smkn9semarang.sch.id', 'kepala_sekolah' => 'Drs. Rusman, M.Pd.', 'status' => 'negeri'],

            // BANYUMANIK
            ['npsn' => '20328929', 'nama' => 'SMA Negeri 11 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Pendidikan Gg. XIV No.1, Pudakpayung, Banyumanik', 'desa_id' => 65, 'rw' => '01', 'rt' => '01', 'no_telp' => '024768888', 'no_fax' => '024768888', 'lat' => -7.0500, 'long' => 110.3700, 'email' => 'sman11smg@sch.id', 'website' => 'https://sman11semarang.sch.id', 'kepala_sekolah' => 'Drs. Wachid, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328930', 'nama' => 'SMK Negeri 10 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Pedalangan No. 45, Pedalangan, Banyumanik', 'desa_id' => 67, 'rw' => '02', 'rt' => '03', 'no_telp' => '024769999', 'no_fax' => '024769999', 'lat' => -7.0550, 'long' => 110.3650, 'email' => 'smkn10smg@sch.id', 'website' => 'https://smkn10semarang.sch.id', 'kepala_sekolah' => 'Drs. Wiyanto, M.Pd.', 'status' => 'negeri'],

            // GUNUNGPATI
            ['npsn' => '20328931', 'nama' => 'SMA Negeri 12 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Gunungpati No. 56, Gunungpati, Gunungpati', 'desa_id' => 73, 'rw' => '01', 'rt' => '01', 'no_telp' => '024760000', 'no_fax' => '024760000', 'lat' => -7.0600, 'long' => 110.3550, 'email' => 'sman12smg@sch.id', 'website' => 'https://sman12semarang.sch.id', 'kepala_sekolah' => 'Drs. Yusuf, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328932', 'nama' => 'SMK Negeri 11 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Sekaran No. 23, Sekaran, Gunungpati', 'desa_id' => 74, 'rw' => '02', 'rt' => '02', 'no_telp' => '024761111', 'no_fax' => '024761111', 'lat' => -7.0650, 'long' => 110.3500, 'email' => 'smkn11smg@sch.id', 'website' => 'https://smkn11semarang.sch.id', 'kepala_sekolah' => 'Drs. Zainul, M.Pd.', 'status' => 'negeri'],

            // MIJEN
            ['npsn' => '20328933', 'nama' => 'SMA Negeri 13 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Mijen No. 34, Mijen, Mijen', 'desa_id' => 81, 'rw' => '01', 'rt' => '01', 'no_telp' => '024762222', 'no_fax' => '024762222', 'lat' => -7.0700, 'long' => 110.3400, 'email' => 'sman13smg@sch.id', 'website' => 'https://sman13semarang.sch.id', 'kepala_sekolah' => 'Drs. Abdurrahman, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328934', 'nama' => 'SMK Negeri 12 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Cangkiran No. 12, Cangkiran, Mijen', 'desa_id' => 83, 'rw' => '02', 'rt' => '03', 'no_telp' => '024763333', 'no_fax' => '024763333', 'lat' => -7.0750, 'long' => 110.3350, 'email' => 'smkn12smg@sch.id', 'website' => 'https://smkn12semarang.sch.id', 'kepala_sekolah' => 'Drs. Achmad, M.Pd.', 'status' => 'negeri'],

            // NGALIYAN
            ['npsn' => '20328935', 'nama' => 'SMA Negeri 14 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Kokrosono No.45, Ngaliyan, Ngaliyan', 'desa_id' => 92, 'rw' => '01', 'rt' => '01', 'no_telp' => '024764444', 'no_fax' => '024764444', 'lat' => -7.0800, 'long' => 110.3250, 'email' => 'sman14smg@sch.id', 'website' => 'https://sman14semarang.sch.id', 'kepala_sekolah' => 'Drs. Adnan, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328936', 'nama' => 'SMK Negeri 13 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Purwoyoso No. 45, Purwoyoso, Ngaliyan', 'desa_id' => 97, 'rw' => '02', 'rt' => '02', 'no_telp' => '024765555', 'no_fax' => '024765555', 'lat' => -7.0850, 'long' => 110.3200, 'email' => 'smkn13smg@sch.id', 'website' => 'https://smkn13semarang.sch.id', 'kepala_sekolah' => 'Drs. Amir, M.Pd.', 'status' => 'negeri'],

            // TUGU
            ['npsn' => '20328937', 'nama' => 'SMA Negeri 15 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Tugurejo No. 34, Tugurejo, Tugu', 'desa_id' => 107, 'rw' => '01', 'rt' => '01', 'no_telp' => '024766666', 'no_fax' => '024766666', 'lat' => -6.9300, 'long' => 110.3100, 'email' => 'sman15smg@sch.id', 'website' => 'https://sman15semarang.sch.id', 'kepala_sekolah' => 'Drs. Arsyid, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328938', 'nama' => 'SMK Negeri 14 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Mangkang No. 56, Mangkang Kulon, Tugu', 'desa_id' => 103, 'rw' => '02', 'rt' => '03', 'no_telp' => '024767777', 'no_fax' => '024767777', 'lat' => -6.9350, 'long' => 110.3050, 'email' => 'smkn14smg@sch.id', 'website' => 'https://smkn14semarang.sch.id', 'kepala_sekolah' => 'Drs. Arief, M.Pd.', 'status' => 'negeri'],

            // CANDISARI
            ['npsn' => '20328939', 'nama' => 'SMA Negeri 16 Semarang', 'jenjang' => 'SMA', 'alamat' => 'Jl. Candi No. 90, Candi, Candisari', 'desa_id' => 114, 'rw' => '01', 'rt' => '01', 'no_telp' => '024768888', 'no_fax' => '024768888', 'lat' => -6.9400, 'long' => 110.2950, 'email' => 'sman16smg@sch.id', 'website' => 'https://sman16semarang.sch.id', 'kepala_sekolah' => 'Drs. Aris, M.Pd.', 'status' => 'negeri'],
            ['npsn' => '20328940', 'nama' => 'SMK Negeri 15 Semarang', 'jenjang' => 'SMK', 'alamat' => 'Jl. Tegalsari No. 12, Tegalsari, Candisari', 'desa_id' => 111, 'rw' => '02', 'rt' => '02', 'no_telp' => '024769999', 'no_fax' => '024769999', 'lat' => -6.9450, 'long' => 110.2900, 'email' => 'smkn15smg@sch.id', 'website' => 'https://smkn15semarang.sch.id', 'kepala_sekolah' => 'Drs. Arno, M.Pd.', 'status' => 'negeri'],
        ];

        foreach ($schools as $school) {
            DB::table('sekolahs')->insert([
                'npsn' => $school['npsn'],
                'nama' => $school['nama'],
                'jenjang' => $school['jenjang'],
                'alamat' => $school['alamat'],
                'desa_id' => $school['desa_id'],
                'rw' => $school['rw'],
                'rt' => $school['rt'],
                'no_telp' => $school['no_telp'],
                'no_fax' => $school['no_fax'],
                'lat' => $school['lat'],
                'long' => $school['long'],
                'image' => 'sekolah.jpg',
                'email' => $school['email'],
                'website' => $school['website'],
                'kepala_sekolah' => $school['kepala_sekolah'],
                'status' => $school['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}