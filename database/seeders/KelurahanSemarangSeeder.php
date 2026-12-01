<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KelurahanSemarangSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Bersihkan tabel desas sebelum mengisi ulang
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('desas')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $data = [
            // === SEMARANG BARAT (8 KELURAHAN) ===
            ['kecamatan_id' => 1, 'kode' => '3374011001', 'desa' => 'KEMBANGARUM'],
            ['kecamatan_id' => 1, 'kode' => '3374011002', 'desa' => 'MANYARAN'],
            ['kecamatan_id' => 1, 'kode' => '3374011003', 'desa' => 'BONGSARI'],
            ['kecamatan_id' => 1, 'kode' => '3374011004', 'desa' => 'GISIKDRONO'],
            ['kecamatan_id' => 1, 'kode' => '3374011005', 'desa' => 'TAMBAKHARJO'],
            ['kecamatan_id' => 1, 'kode' => '3374011006', 'desa' => 'ROWOSARI'],
            ['kecamatan_id' => 1, 'kode' => '3374011007', 'desa' => 'TANJUNG EMAS'],
            ['kecamatan_id' => 1, 'kode' => '3374011008', 'desa' => 'PENGGARON'],

            // === SEMARANG TIMUR (6 KELURAHAN) ===
            ['kecamatan_id' => 2, 'kode' => '3374021001', 'desa' => 'KEMIJEN'],
            ['kecamatan_id' => 2, 'kode' => '3374021002', 'desa' => 'REJOMULYO'],
            ['kecamatan_id' => 2, 'kode' => '3374021003', 'desa' => 'MLATIBARU'],
            ['kecamatan_id' => 2, 'kode' => '3374021004', 'desa' => 'BUGANGAN'],
            ['kecamatan_id' => 2, 'kode' => '3374021005', 'desa' => 'REJOSARI'],
            ['kecamatan_id' => 2, 'kode' => '3374021006', 'desa' => 'MUKTIHARJO KIDUL'],

            // === SEMARANG UTARA (6 KELURAHAN) ===
            ['kecamatan_id' => 3, 'kode' => '3374031001', 'desa' => 'BANDARHARJO'],
            ['kecamatan_id' => 3, 'kode' => '3374031002', 'desa' => 'BULU LOR'],
            ['kecamatan_id' => 3, 'kode' => '3374031003', 'desa' => 'PLOMBOKAN'],
            ['kecamatan_id' => 3, 'kode' => '3374031004', 'desa' => 'TANJUNG MAS'],
            ['kecamatan_id' => 3, 'kode' => '3374031005', 'desa' => 'DADAPSARI'],
            ['kecamatan_id' => 3, 'kode' => '3374031006', 'desa' => 'BULU KIDUL'],

            // === SEMARANG TENGAH (6 KELURAHAN) ===
            ['kecamatan_id' => 4, 'kode' => '3374041001', 'desa' => 'MIROTO'],
            ['kecamatan_id' => 4, 'kode' => '3374041002', 'desa' => 'BRUMBUNGAN'],
            ['kecamatan_id' => 4, 'kode' => '3374041003', 'desa' => 'JAGALAN'],
            ['kecamatan_id' => 4, 'kode' => '3374041004', 'desa' => 'SEKAYU'],
            ['kecamatan_id' => 4, 'kode' => '3374041005', 'desa' => 'PEKUNDEN'],
            ['kecamatan_id' => 4, 'kode' => '3374041006', 'desa' => 'TANJUNG REJO'],

            // === SEMARANG SELATAN (7 KELURAHAN) ===
            ['kecamatan_id' => 5, 'kode' => '3374051001', 'desa' => 'BULUSTALAN'],
            ['kecamatan_id' => 5, 'kode' => '3374051002', 'desa' => 'RANDUSARI'],
            ['kecamatan_id' => 5, 'kode' => '3374051003', 'desa' => 'PLEBURAN'],
            ['kecamatan_id' => 5, 'kode' => '3374051004', 'desa' => 'WONODRI'],
            ['kecamatan_id' => 5, 'kode' => '3374051005', 'desa' => 'LAMPER TENGAH'],
            ['kecamatan_id' => 5, 'kode' => '3374051006', 'desa' => 'KALIGAWE'],
            ['kecamatan_id' => 5, 'kode' => '3374051007', 'desa' => 'LAMPER KIDUL'],

            // === GAJAHMUNGKUR (5 KELURAHAN) ===
            ['kecamatan_id' => 6, 'kode' => '3374061001', 'desa' => 'BENDUNGAN'],
            ['kecamatan_id' => 6, 'kode' => '3374061002', 'desa' => 'SAMPANGAN'],
            ['kecamatan_id' => 6, 'kode' => '3374061003', 'desa' => 'GAJAHMUNGKUR'],
            ['kecamatan_id' => 6, 'kode' => '3374061004', 'desa' => 'LEMPONGSARI'],
            ['kecamatan_id' => 6, 'kode' => '3374061005', 'desa' => 'PETOMPON'],

            // === GAYAMSARI (6 KELURAHAN) ===
            ['kecamatan_id' => 7, 'kode' => '3374071001', 'desa' => 'GAYAMSARI'],
            ['kecamatan_id' => 7, 'kode' => '3374071002', 'desa' => 'PANDANSARI'],
            ['kecamatan_id' => 7, 'kode' => '3374071003', 'desa' => 'SAMBIREJO'],
            ['kecamatan_id' => 7, 'kode' => '3374071004', 'desa' => 'SIWALAN'],
            ['kecamatan_id' => 7, 'kode' => '3374071005', 'desa' => 'TAMBAKREJO'],
            ['kecamatan_id' => 7, 'kode' => '3374071006', 'desa' => 'RANDUGARUT'],

            // === GENUK (8 KELURAHAN) ===
            ['kecamatan_id' => 8, 'kode' => '3374081001', 'desa' => 'BANGETAYU KULON'],
            ['kecamatan_id' => 8, 'kode' => '3374081002', 'desa' => 'BANGETAYU WETAN'],
            ['kecamatan_id' => 8, 'kode' => '3374081003', 'desa' => 'GENUK SARI'],
            ['kecamatan_id' => 8, 'kode' => '3374081004', 'desa' => 'KARANGROTO'],
            ['kecamatan_id' => 8, 'kode' => '3374081005', 'desa' => 'TERBOYO KULON'],
            ['kecamatan_id' => 8, 'kode' => '3374081006', 'desa' => 'TERBOYO WETAN'],
            ['kecamatan_id' => 8, 'kode' => '3374081007', 'desa' => 'MUKTIHARJO UTARA'],
            ['kecamatan_id' => 8, 'kode' => '3374081008', 'desa' => 'PENGGARON KIDUL'],

            // === PEDURUNGAN (8 KELURAHAN) ===
            ['kecamatan_id' => 9, 'kode' => '3374091001', 'desa' => 'TLOGOSARI KULON'],
            ['kecamatan_id' => 9, 'kode' => '3374091002', 'desa' => 'TLOGOSARI WETAN'],
            ['kecamatan_id' => 9, 'kode' => '3374091003', 'desa' => 'PEDURUNGAN TENGAH'],
            ['kecamatan_id' => 9, 'kode' => '3374091004', 'desa' => 'PEDURUNGAN KIDUL'],
            ['kecamatan_id' => 9, 'kode' => '3374091005', 'desa' => 'PEDURUNGAN LOR'],
            ['kecamatan_id' => 9, 'kode' => '3374091006', 'desa' => 'KALICARI'],
            ['kecamatan_id' => 9, 'kode' => '3374091007', 'desa' => 'BULUSTALAN'],
            ['kecamatan_id' => 9, 'kode' => '3374091008', 'desa' => 'PENGGARON LOR'],

            // === TEMBALANG (8 KELURAHAN) ===
            ['kecamatan_id' => 10, 'kode' => '3374101001', 'desa' => 'TEMBALANG'],
            ['kecamatan_id' => 10, 'kode' => '3374101002', 'desa' => 'SAMBIROTO'],
            ['kecamatan_id' => 10, 'kode' => '3374101003', 'desa' => 'METESEH'],
            ['kecamatan_id' => 10, 'kode' => '3374101004', 'desa' => 'SENDANGMULYO'],
            ['kecamatan_id' => 10, 'kode' => '3374101005', 'desa' => 'KEDUNGMUNDU'],
            ['kecamatan_id' => 10, 'kode' => '3374101006', 'desa' => 'BULUSAN'],
            ['kecamatan_id' => 10, 'kode' => '3374101007', 'desa' => 'TANDANG'],
            ['kecamatan_id' => 10, 'kode' => '3374101008', 'desa' => 'ROWOSARI'],

            // === BANYUMANIK (8 KELURAHAN) ===
            ['kecamatan_id' => 11, 'kode' => '3374111001', 'desa' => 'BANYUMANIK'],
            ['kecamatan_id' => 11, 'kode' => '3374111002', 'desa' => 'SRONDOL WETAN'],
            ['kecamatan_id' => 11, 'kode' => '3374111003', 'desa' => 'PEDALANGAN'],
            ['kecamatan_id' => 11, 'kode' => '3374111004', 'desa' => 'NGESREP'],
            ['kecamatan_id' => 11, 'kode' => '3374111005', 'desa' => 'PUDAKPAYUNG'],
            ['kecamatan_id' => 11, 'kode' => '3374111006', 'desa' => 'SRONDOL KULON'],
            ['kecamatan_id' => 11, 'kode' => '3374111007', 'desa' => 'TINJOMOYO'],
            ['kecamatan_id' => 11, 'kode' => '3374111008', 'desa' => 'PODOREJO'],

            // === GUNUNGPATI (8 KELURAHAN) ===
            ['kecamatan_id' => 12, 'kode' => '3374121001', 'desa' => 'GUNUNGPATI'],
            ['kecamatan_id' => 12, 'kode' => '3374121002', 'desa' => 'SEKARAN'],
            ['kecamatan_id' => 12, 'kode' => '3374121003', 'desa' => 'MANGUNSARI'],
            ['kecamatan_id' => 12, 'kode' => '3374121004', 'desa' => 'PATEMON'],
            ['kecamatan_id' => 12, 'kode' => '3374121005', 'desa' => 'SUKOREJO'],
            ['kecamatan_id' => 12, 'kode' => '3374121006', 'desa' => 'PLUMBUNGAN'],
            ['kecamatan_id' => 12, 'kode' => '3374121007', 'desa' => 'KALIPUCANG'],
            ['kecamatan_id' => 12, 'kode' => '3374121008', 'desa' => 'SEDAYU'],

            // === MIJEN (7 KELURAHAN) ===
            ['kecamatan_id' => 13, 'kode' => '3374131001', 'desa' => 'MIJEN'],
            ['kecamatan_id' => 13, 'kode' => '3374131002', 'desa' => 'WONOLOPO'],
            ['kecamatan_id' => 13, 'kode' => '3374131003', 'desa' => 'CANGKIRAN'],
            ['kecamatan_id' => 13, 'kode' => '3374131004', 'desa' => 'JATISARI'],
            ['kecamatan_id' => 13, 'kode' => '3374131005', 'desa' => 'WONOPLUMBON'],
            ['kecamatan_id' => 13, 'kode' => '3374131006', 'desa' => 'KARANGROTO'],
            ['kecamatan_id' => 13, 'kode' => '3374131007', 'desa' => 'PURWOYOSO'],

            // === NGALIYAN (10 KELURAHAN) ===
            ['kecamatan_id' => 14, 'kode' => '3374141001', 'desa' => 'BAMBANKEREP'],
            ['kecamatan_id' => 14, 'kode' => '3374141002', 'desa' => 'BERINGIN'],
            ['kecamatan_id' => 14, 'kode' => '3374141003', 'desa' => 'GONDORIYO'],
            ['kecamatan_id' => 14, 'kode' => '3374141004', 'desa' => 'KALIPANCUR'],
            ['kecamatan_id' => 14, 'kode' => '3374141005', 'desa' => 'NGALIYAN'],
            ['kecamatan_id' => 14, 'kode' => '3374141006', 'desa' => 'PODOREJO'],
            ['kecamatan_id' => 14, 'kode' => '3374141007', 'desa' => 'PURWOYOSO'],
            ['kecamatan_id' => 14, 'kode' => '3374141008', 'desa' => 'TAMBAKAJI'],
            ['kecamatan_id' => 14, 'kode' => '3374141009', 'desa' => 'WATES'],
            ['kecamatan_id' => 14, 'kode' => '3374141010', 'desa' => 'WONOSARI'],

            // === TUGU (7 KELURAHAN) ===
            ['kecamatan_id' => 15, 'kode' => '3374151001', 'desa' => 'JERAKAH'],
            ['kecamatan_id' => 15, 'kode' => '3374151002', 'desa' => 'KARANGANYAR'],
            ['kecamatan_id' => 15, 'kode' => '3374151003', 'desa' => 'MANGKANG KULON'],
            ['kecamatan_id' => 15, 'kode' => '3374151004', 'desa' => 'MANGKANG WETAN'],
            ['kecamatan_id' => 15, 'kode' => '3374151005', 'desa' => 'MANGUNHARJO'],
            ['kecamatan_id' => 15, 'kode' => '3374151006', 'desa' => 'RANDUGARUT'],
            ['kecamatan_id' => 15, 'kode' => '3374151007', 'desa' => 'TUGUREJO'],

            // === CANDISARI (6 KELURAHAN) ===
            ['kecamatan_id' => 16, 'kode' => '3374161001', 'desa' => 'JATINGALEH'],
            ['kecamatan_id' => 16, 'kode' => '3374161002', 'desa' => 'KARANGANYAR GUNUNG'],
            ['kecamatan_id' => 16, 'kode' => '3374161003', 'desa' => 'TEGALSARI'],
            ['kecamatan_id' => 16, 'kode' => '3374161004', 'desa' => 'WONOTINGAL'],
            ['kecamatan_id' => 16, 'kode' => '3374161005', 'desa' => 'CANDI'],
            ['kecamatan_id' => 16, 'kode' => '3374161006', 'desa' => 'PURWOSARI'],
            ['kecamatan_id' => 16, 'kode' => '3374161007', 'desa' => 'KAMULYAN'],
            ['kecamatan_id' => 16, 'kode' => '3374161008', 'desa' => 'SARIWANGON'],
            ['kecamatan_id' => 16, 'kode' => '3374161009', 'desa' => 'SENDANG'],
        ];

        foreach ($data as $val) {
            DB::table('desas')->insert([
                'kecamatan_id' => $val['kecamatan_id'],
                'kode'         => $val['kode'],
                'desa'         => $val['desa'],
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
        }
    }
}