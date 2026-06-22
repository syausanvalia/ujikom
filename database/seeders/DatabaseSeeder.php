<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Supplier;
use App\Models\Obat;
use App\Models\DiseaseCategory;
use App\Models\DiseaseSearch;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\PembelianDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key checks for clean seeding
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        Pelanggan::truncate();
        Supplier::truncate();
        Obat::truncate();
        DiseaseCategory::truncate();
        DB::table('disease_medicines')->truncate();
        DiseaseSearch::truncate();
        Penjualan::truncate();
        PenjualanDetail::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Seed Admin
        User::create([
            'name' => 'Admin Apotek',
            'email' => 'admin@apotek.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Seed Apoteker
        User::create([
            'name' => 'Apoteker Sehat',
            'email' => 'apoteker@apotek.com',
            'password' => Hash::make('password123'),
            'role' => 'apoteker',
        ]);

        // 3. Seed Pelanggan User & Profile
        $pelangganUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);

        Pelanggan::create([
            'KdPelanggan' => 'PEL-0001',
            'NmPelanggan' => 'Budi Santoso',
            'Alamat' => 'Jl. Merdeka No. 10',
            'Kota' => 'Bandung',
            'Telpon' => '0812345678',
            'user_id' => $pelangganUser->id,
        ]);

        // 4. Seed Suppliers
        $sup1 = Supplier::create([
            'KdSuplier' => 'SPL-001',
            'NmSupler' => 'PT. Kimia Farma',
            'Alamat' => 'Jl. Kiara Condong No. 12',
            'Kota' => 'Bandung',
            'Telpon' => '022-720123',
        ]);

        $sup2 = Supplier::create([
            'KdSuplier' => 'SPL-002',
            'NmSupler' => 'PT. Kalbe Farma',
            'Alamat' => 'Jl. Jenderal Sudirman No. 45',
            'Kota' => 'Jakarta',
            'Telpon' => '021-456789',
        ]);

        // 5. Seed Drugs
        $obt1 = Obat::create([
            'KdObat' => 'OBT-001',
            'NmObat' => 'Paracetamol 500mg',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 5000,
            'HargaJual' => 7500,
            'Stok' => 100,
            'KdSuplier' => $sup1->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2027-12-31',
            'deskripsi' => 'Obat penurun demam dan pereda nyeri kepala ringan.',
            'dosis' => 'Dewasa: 1-2 tablet, 3-4 kali sehari.',
            'efek_samping' => 'Penggunaan jangka panjang dapat memicu kerusakan hati.'
        ]);

        $obt2 = Obat::create([
            'KdObat' => 'OBT-002',
            'NmObat' => 'Amoxicillin 500mg',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 10000,
            'HargaJual' => 15000,
            'Stok' => 50,
            'KdSuplier' => $sup2->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2026-10-15',
            'deskripsi' => 'Antibiotik berspektrum luas untuk membasmi infeksi bakteri.',
            'dosis' => 'Harus dengan resep dokter. Umumnya 1 tablet per 8 jam.'
        ]);

        $obt3 = Obat::create([
            'KdObat' => 'OBT-003',
            'NmObat' => 'OBH Tropica',
            'Jenis' => 'Sirup',
            'Satuan' => 'Botol',
            'HargaBeli' => 15000,
            'HargaJual' => 22000,
            'Stok' => 30,
            'KdSuplier' => $sup1->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2026-08-01',
            'deskripsi' => 'Sirup obat batuk hitam berdahak untuk melegakan tenggorokan.',
            'dosis' => '3 kali sehari 15ml.'
        ]);

        $obt4 = Obat::create([
            'KdObat' => 'OBT-004',
            'NmObat' => 'Antasida Doen',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 2000,
            'HargaJual' => 3500,
            'Stok' => 10,
            'KdSuplier' => $sup2->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2026-05-01', // Expired compared to June 22, 2026
            'deskripsi' => 'Meredakan sakit maag dan asam lambung berlebih.',
            'dosis' => 'Kunyah 1-2 tablet sebelum makan.'
        ]);

        $obt5 = Obat::create([
            'KdObat' => 'OBT-005',
            'NmObat' => 'Decolgen',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 4500,
            'HargaJual' => 6500,
            'Stok' => 80,
            'KdSuplier' => $sup1->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2027-01-20',
            'deskripsi' => 'Mengobati gejala flu seperti demam, sakit kepala, bersin, dan hidung tersumbat.',
            'dosis' => '3 kali sehari 1 tablet.'
        ]);

        $obt6 = Obat::create([
            'KdObat' => 'OBT-006',
            'NmObat' => 'Promag',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 6000,
            'HargaJual' => 8500,
            'Stok' => 120,
            'KdSuplier' => $sup2->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2027-08-11',
            'deskripsi' => 'Obat maag kunyah yang cepat menetralkan asam lambung.',
            'dosis' => '1-2 tablet dikunyah segera saat gejala menyerang.'
        ]);

        $obt7 = Obat::create([
            'KdObat' => 'OBT-007',
            'NmObat' => 'Diapet',
            'Jenis' => 'Kapsul',
            'Satuan' => 'Strip',
            'HargaBeli' => 5000,
            'HargaJual' => 7000,
            'Stok' => 90,
            'KdSuplier' => $sup1->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2027-03-05',
            'deskripsi' => 'Membantu memadatkan fases dan mengurangi frekuensi buang air besar (mencegah mencret).',
            'dosis' => '2 kapsul sekali minum, ulangi per 4 jam.'
        ]);

        $obt8 = Obat::create([
            'KdObat' => 'OBT-008',
            'NmObat' => 'CTM',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 1500,
            'HargaJual' => 3000,
            'Stok' => 200,
            'KdSuplier' => $sup2->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2028-06-30',
            'deskripsi' => 'Antihistamin untuk meredakan gatal alergi dan biduran.',
            'dosis' => '1 tablet menjelang tidur. Menyebabkan kantuk.'
        ]);

        $obt9 = Obat::create([
            'KdObat' => 'OBT-009',
            'NmObat' => 'Imboost Force',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 45000,
            'HargaJual' => 55000,
            'Stok' => 40,
            'KdSuplier' => $sup1->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2027-11-18',
            'deskripsi' => 'Suplemen imun booster untuk menjaga pertahanan tubuh dari penyakit.',
            'dosis' => '1 tablet sehari.'
        ]);

        $obt10 = Obat::create([
            'KdObat' => 'OBT-010',
            'NmObat' => 'Bodrex',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 3000,
            'HargaJual' => 4500,
            'Stok' => 150,
            'KdSuplier' => $sup2->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2027-04-12',
            'deskripsi' => 'Meredakan sakit kepala, sakit gigi, dan menurunkan demam.',
            'dosis' => '3 kali sehari 1 tablet.'
        ]);

        $obt11 = Obat::create([
            'KdObat' => 'OBT-011',
            'NmObat' => 'Woods Peppermint Antitussive',
            'Jenis' => 'Sirup',
            'Satuan' => 'Botol',
            'HargaBeli' => 18000,
            'HargaJual' => 24000,
            'Stok' => 25,
            'KdSuplier' => $sup1->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2026-11-22',
            'deskripsi' => 'Meredakan batuk tidak berdahak (batuk kering) yang disertai alergi.',
            'dosis' => '3 kali sehari 10ml.'
        ]);

        $obt12 = Obat::create([
            'KdObat' => 'OBT-012',
            'NmObat' => 'Mixagrip Flu',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 2500,
            'HargaJual' => 4000,
            'Stok' => 95,
            'KdSuplier' => $sup2->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2027-09-01',
            'deskripsi' => 'Meredakan bersin-bersin, hidung tersumbat, demam dan sakit kepala karena flu.',
            'dosis' => '3-4 kali sehari 1 tablet.'
        ]);

        $obt13 = Obat::create([
            'KdObat' => 'OBT-013',
            'NmObat' => 'Mylanta Cair',
            'Jenis' => 'Sirup',
            'Satuan' => 'Botol',
            'HargaBeli' => 14000,
            'HargaJual' => 19500,
            'Stok' => 35,
            'KdSuplier' => $sup2->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2026-12-05',
            'deskripsi' => 'Membantu menetralkan asam lambung yang perih, mual, dan kembung.',
            'dosis' => '1-2 sendok takar sebelum makan.'
        ]);

        $obt14 = Obat::create([
            'KdObat' => 'OBT-014',
            'NmObat' => 'Entrostop',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 6000,
            'HargaJual' => 8500,
            'Stok' => 85,
            'KdSuplier' => $sup1->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2027-07-15',
            'deskripsi' => 'Menyerap racun penyebab diare dan menghentikan frekuensi BAB.',
            'dosis' => '2 tablet setiap selesai buang air besar.'
        ]);

        $obt15 = Obat::create([
            'KdObat' => 'OBT-015',
            'NmObat' => 'Vitamin C 500mg',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 4000,
            'HargaJual' => 6000,
            'Stok' => 180,
            'KdSuplier' => $sup2->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2028-01-10',
            'deskripsi' => 'Meningkatkan imunitas, memelihara kesehatan kulit dan mencegah sariawan.',
            'dosis' => '1-2 tablet sehari setelah makan.'
        ]);

        // 6. Seed Disease Categories
        $catDemam = DiseaseCategory::create([
            'nama_penyakit' => 'Demam',
            'deskripsi' => 'Mengatasi demam, tubuh panas tinggi, menggigil, meriang'
        ]);
        $catBatuk = DiseaseCategory::create([
            'nama_penyakit' => 'Batuk',
            'deskripsi' => 'Mengatasi batuk berdahak, batuk kering, gatal tenggorokan'
        ]);
        $catFlu = DiseaseCategory::create([
            'nama_penyakit' => 'Flu',
            'deskripsi' => 'Mengatasi flu, pilek, hidung tersumbat, bersin-bersin'
        ]);
        $catMaag = DiseaseCategory::create([
            'nama_penyakit' => 'Maag',
            'deskripsi' => 'Mengatasi sakit maag, nyeri lambung, perut kembung, asam lambung naik, perih ulu hati'
        ]);
        $catDiare = DiseaseCategory::create([
            'nama_penyakit' => 'Diare',
            'deskripsi' => 'Mengatasi diare, mencret, sakit perut, buang air besar terus menerus'
        ]);
        $catAlergi = DiseaseCategory::create([
            'nama_penyakit' => 'Alergi',
            'deskripsi' => 'Mengatasi alergi, gatal-gatal, biduran, bintik merah, bersin karena debu'
        ]);
        $catSakitKepala = DiseaseCategory::create([
            'nama_penyakit' => 'Sakit Kepala',
            'deskripsi' => 'Mengatasi pusing, sakit kepala sebelah, migrain, sakit kepala tegang'
        ]);
        $catVitamin = DiseaseCategory::create([
            'nama_penyakit' => 'Vitamin',
            'deskripsi' => 'Menjaga daya tahan tubuh, vitamin, suplemen kesehatan, multivitamin'
        ]);

        // 7. Map Medicines to Disease Categories (Many-to-Many)
        $obt1->diseases()->attach([$catDemam->id, $catSakitKepala->id]); // Paracetamol -> Demam, Sakit Kepala
        $obt3->diseases()->attach([$catBatuk->id]); // OBH -> Batuk
        $obt4->diseases()->attach([$catMaag->id]); // Antasida -> Maag
        $obt5->diseases()->attach([$catFlu->id, $catDemam->id]); // Decolgen -> Flu, Demam
        $obt6->diseases()->attach([$catMaag->id]); // Promag -> Maag
        $obt7->diseases()->attach([$catDiare->id]); // Diapet -> Diare
        $obt8->diseases()->attach([$catAlergi->id]); // CTM -> Alergi
        $obt9->diseases()->attach([$catVitamin->id]); // Imboost -> Vitamin
        $obt10->diseases()->attach([$catSakitKepala->id, $catDemam->id]); // Bodrex -> Sakit Kepala, Demam
        $obt11->diseases()->attach([$catBatuk->id]); // Woods -> Batuk
        $obt12->diseases()->attach([$catFlu->id]); // Mixagrip -> Flu
        $obt13->diseases()->attach([$catMaag->id]); // Mylanta -> Maag
        $obt14->diseases()->attach([$catDiare->id]); // Entrostop -> Diare
        $obt15->diseases()->attach([$catVitamin->id]); // Vit C -> Vitamin

        // 8. Seed Dummy Search Logs (for dashboard pie chart: Demam 35%, Flu 25%, Batuk 20%, Maag 10%, Diare 5%, Alergi 3%, Sakit Kepala 2%)
        // Total 100 searches
        for ($i = 0; $i < 35; $i++) {
            DiseaseSearch::create(['disease_id' => $catDemam->id, 'created_at' => now()->subDays(rand(1, 30))]);
        }
        for ($i = 0; $i < 25; $i++) {
            DiseaseSearch::create(['disease_id' => $catFlu->id, 'created_at' => now()->subDays(rand(1, 30))]);
        }
        for ($i = 0; $i < 20; $i++) {
            DiseaseSearch::create(['disease_id' => $catBatuk->id, 'created_at' => now()->subDays(rand(1, 30))]);
        }
        for ($i = 0; $i < 10; $i++) {
            DiseaseSearch::create(['disease_id' => $catMaag->id, 'created_at' => now()->subDays(rand(1, 30))]);
        }
        for ($i = 0; $i < 5; $i++) {
            DiseaseSearch::create(['disease_id' => $catDiare->id, 'created_at' => now()->subDays(rand(1, 30))]);
        }
        for ($i = 0; $i < 3; $i++) {
            DiseaseSearch::create(['disease_id' => $catAlergi->id, 'created_at' => now()->subDays(rand(1, 30))]);
        }
        for ($i = 0; $i < 2; $i++) {
            DiseaseSearch::create(['disease_id' => $catSakitKepala->id, 'created_at' => now()->subDays(rand(1, 30))]);
        }

        // 9. Seed some sales to draw beautiful "Best Selling Drugs per Disease Category" bar chart
        // Let's create transactions
        $inv1 = Penjualan::create([
            'Nota' => 'INV-20260620-0001',
            'TglNota' => now()->subDays(2),
            'KdPelanggan' => 'PEL-0001',
            'Diskon' => 0
        ]);
        PenjualanDetail::create(['Nota' => $inv1->Nota, 'KdObat' => 'OBT-001', 'Jumlah' => 20]); // Paracetamol (Demam/SakitKepala)
        PenjualanDetail::create(['Nota' => $inv1->Nota, 'KdObat' => 'OBT-005', 'Jumlah' => 15]); // Decolgen (Flu/Demam)

        $inv2 = Penjualan::create([
            'Nota' => 'INV-20260621-0001',
            'TglNota' => now()->subDays(1),
            'KdPelanggan' => 'PEL-0001',
            'Diskon' => 0
        ]);
        PenjualanDetail::create(['Nota' => $inv2->Nota, 'KdObat' => 'OBT-006', 'Jumlah' => 10]); // Promag (Maag)
        PenjualanDetail::create(['Nota' => $inv2->Nota, 'KdObat' => 'OBT-003', 'Jumlah' => 12]); // OBH (Batuk)
    }
}
