<?php

namespace Database\Seeders;

use App\Models\Instansi;
use App\Models\Lokasi;
use App\Models\Pengguna;
use App\Models\Resource;
use App\Models\RumahSakit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SurabayaMasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder tambahan khusus lingkungan development lokal.
        if (!app()->environment('local')) {
            throw new \RuntimeException(
                'SurabayaMasterDataSeeder hanya boleh dijalankan pada environment local.'
            );
        }

        $agencies = [

            // ==========================================
            // SURABAYA UTARA
            // ==========================================

            [
                'nama' => 'Polsek Kenjeran',
                'jenis' => 'Kepolisian',
                'alamat' => 'Jl. Nambangan No. 9, Tanah Kali Kedinding, Kenjeran, Surabaya, Jawa Timur 60129',
                'telepon' => '031-8667855',
                'latitude' => -7.2468,
                'longitude' => 112.7741,
                'email' => 'polsek.kenjeran',
                'resources' => [
                    ['Tim 1 SPKT Polsek Kenjeran', 'Polisi', 4],
                    ['Tim 2 SPKT Polsek Kenjeran', 'Polisi', 4],
                ],
            ],

            [
                'nama' => 'Unit Operasional DPKP Kota Surabaya - Pos Pembantu Bulak',
                'jenis' => 'Pemadam Kebakaran',
                'alamat' => 'Jl. Kyai Tambak Deres No. 252, Bulak, Surabaya, Jawa Timur 60124',
                'telepon' => '031-51503072',
                'latitude' => -7.2316230,
                'longitude' => 112.7855090,
                'email' => 'damkar.bulak',
                'resources' => [
                    ['Mobil Kebakaran 4000', 'Pemadam Kebakaran', 18],
                ],
            ],

            [
                'nama' => 'Unit Ambulans RS PHC Surabaya',
                'jenis' => 'Ambulans Rumah Sakit',
                'alamat' => 'Jl. Prapat Kurung Selatan No. 1, Perak Utara, Surabaya, Jawa Timur 60165',
                'telepon' => '031-3294801-03',
                'latitude' => -7.209724,
                'longitude' => 112.7356839,
                'email' => 'ambulans.phc',
                'resources' => [
                    ['Ambulans RS PHC 01', 'Ambulans', 2],
                    ['Ambulans RS PHC 02', 'Ambulans', 2],
                ],
            ],

            // ==========================================
            // SURABAYA SELATAN
            // ==========================================

            [
                'nama' => 'Polsek Wonokromo',
                'jenis' => 'Kepolisian',
                'alamat' => 'Jl. Joyoboyo No. 1, Sawunggaling, Wonokromo, Surabaya, Jawa Timur 60242',
                'telepon' => '031-5679030',
                'latitude' => -7.2986309,
                'longitude' => 112.7372659,
                'email' => 'polsek.wonokromo',
                'resources' => [
                    ['Unit 1 Samapta Polsek Wonokromo', 'Polisi', 5],
                    ['Unit 2 Samapta Polsek Wonokromo', 'Polisi', 5],
                ],
            ],

            [
                'nama' => 'Unit Operasional DPKP Kota Surabaya - UPTD IV Wiyung',
                'jenis' => 'Pemadam Kebakaran',
                'alamat' => 'Jl. Raya Menganti No. 247, Wiyung, Surabaya, Jawa Timur 60228',
                'telepon' => '031-7523687',
                'latitude' => -7.3143,
                'longitude' => 112.6958,
                'email' => 'damkar.wiyung',
                'resources' => [
                    ['Unit Tempur 1 Rayon IV Wiyung Mobil Kebakaran 3000', 'Pemadam Kebakaran', 15],
                    ['Unit Tempur 2 Rayon IV Wiyung Mobil Kebakaran 5000', 'Pemadam Kebakaran', 15],
                    ['Unit Tempur 3 Rayon IV Wiyung Mobil Kebakaran 10000', 'Pemadam Kebakaran', 15],
                    ['Unit Tempur 4 Rayon IV Wiyung Mobil Kebakaran 12000', 'Pemadam Kebakaran', 15],
                ],
            ],

            [
                'nama' => 'Unit Ambulans RS Bhayangkara H.S. Samsoeri Mertojoso',
                'jenis' => 'Ambulans Rumah Sakit',
                'alamat' => 'Jl. Ahmad Yani No. 116, Ketintang, Gayungan, Surabaya, Jawa Timur 60231',
                'telepon' => '031-8292227',
                'latitude' => -7.3244322,
                'longitude' => 112.7297488,
                'email' => 'ambulans.bhayangkara',
                'resources' => [
                    ['Smile Ambulans 01', 'Ambulans', 3],
                    ['Smile Ambulans 02', 'Ambulans', 3],
                    ['Smile Ambulans 03', 'Ambulans', 3],
                ],
            ],

            // ==========================================
            // SURABAYA TIMUR
            // ==========================================

            [
                'nama' => 'Polsek Tambaksari',
                'jenis' => 'Kepolisian',
                'alamat' => 'Jl. Mendut No. 7, Pacar Keling, Tambaksari, Surabaya, Jawa Timur 60131',
                'telepon' => '031-5034662',
                'latitude' => -7.257128,
                'longitude' => 112.754947,
                'email' => 'polsek.tambaksari',
                'resources' => [
                    ['Unit Samapta 01 Polsek Tambaksari', 'Polisi', 5],
                    ['Unit Samapta 02 Polsek Tambaksari', 'Polisi', 6],
                ],
            ],

            [
                'nama' => 'UPTD III Rungkut Industri',
                'jenis' => 'Pemadam Kebakaran',
                'alamat' => 'Jl. Rungkut Industri XIV No. 8, Kutisari, Tenggilis Mejoyo, Surabaya 60291',
                'telepon' => '031-8411113',
                // Koordinat referensi untuk simulasi lokal.
                'latitude' => -7.3367324,
                'longitude' => 112.7540054,
                'email' => 'damkar.rungkut',
                'resources' => [
                    ['Unit Tempur 01 Mobil Pemadam Kebakaran UPTD III Rungkut Industri', 'Pemadam Kebakaran', 10],
                    ['Unit Tempur 02 Mobil Pemadam Kebakaran UPTD III Rungkut Industri', 'Pemadam Kebakaran', 10],
                    ['Unit Tempur 03 Mobil Pemadam Kebakaran UPTD III Rungkut Industri', 'Pemadam Kebakaran', 10],
                    ['Unit Tempur 04 Mobil Pemadam Kebakaran UPTD III Rungkut Industri', 'Pemadam Kebakaran', 10],
                ],
            ],

            [
                'nama' => 'Unit Ambulans RS Royal Surabaya',
                'jenis' => 'Ambulans Rumah Sakit',
                'alamat' => 'Jl. Rungkut Industri I No. 1, Kendangsari, Tenggilis Mejoyo, Surabaya, Jawa Timur 60292',
                'telepon' => '031-8476111',
                'latitude' => -7.328918,
                'longitude' => 112.750815,
                'email' => 'ambulans.royal',
                'resources' => [
                    ['Ambulans RS Royal Surabaya 01', 'Ambulans', 3],
                    ['Ambulans RS Royal Surabaya 02', 'Ambulans', 3],
                    ['Ambulans RS Royal Surabaya 03', 'Ambulans', 3],
                ],
            ],

            // ==========================================
            // SURABAYA BARAT
            // ==========================================

            [
                'nama' => 'Polsek Tandes',
                'jenis' => 'Kepolisian',
                'alamat' => 'Jl. Raya Darmo Permai Utara No. 1, Tubanan, Tandes, Surabaya, Jawa Timur 60188',
                'telepon' => '031-7312046',
                'latitude' => -7.2595487,
                'longitude' => 112.6890500,
                'email' => 'polsek.tandes',
                'resources' => [
                    ['Unit Samapta 01 Polsek Tandes', 'Polisi', 5],
                    ['Unit Samapta 02 Polsek Tandes', 'Polisi', 5],
                ],
            ],

            [
                'nama' => 'UPTD V Rayon Margomulyo',
                'jenis' => 'Pemadam Kebakaran',
                'alamat' => 'Jl. Margomulyo Industri Raya, Greges, Asemrowo, Surabaya, Jawa Timur 60183',
                'telepon' => '031-7490486',
                'latitude' => -7.2405730,
                'longitude' => 112.6859133,
                'email' => 'damkar.margomulyo',
                'resources' => [
                    ['Unit Tempur 01 Rayon V Margomulyo Mobil Kebakaran 3000', 'Pemadam Kebakaran', 7],
                    ['Unit Tempur 02 Rayon V Margomulyo Mobil Pumper Rayon 5', 'Pemadam Kebakaran', 7],
                    ['Unit Tempur 03 Rayon V Margomulyo Mobil Tangga 52 Meter', 'Pemadam Kebakaran', 6],
                ],
            ],

            [
                'nama' => 'Ambulans RSUD Bhakti Dharma Husada',
                'jenis' => 'Ambulans Rumah Sakit',
                'alamat' => 'Jl. Kendung No. 115-117, Sememi, Benowo, Surabaya, Jawa Timur 60198',
                'telepon' => '031-7409135',
                'latitude' => -7.255668,
                'longitude' => 112.636182,
                'email' => 'ambulans.bdh',
                'resources' => [
                    ['Ambulans RSUD BDH 01', 'Ambulans', 3],
                    ['Ambulans RSUD BDH 02', 'Ambulans', 3],
                    ['Ambulans RSUD BDH 03', 'Ambulans', 3],
                    ['Ambulans RSUD BDH 04', 'Ambulans', 3],
                    ['Ambulans RSUD BDH 05', 'Ambulans', 3],
                ],
            ],

            // ==========================================
            // SURABAYA PUSAT
            // ==========================================

            [
                'nama' => 'Polsek Genteng Polrestabes Surabaya',
                'jenis' => 'Kepolisian',
                'alamat' => 'Jl. Ambengan No. 39, Ketabang, Kec. Genteng, Surabaya, Jawa Timur 60179',
                'telepon' => '031-5341054',
                'latitude' => -7.255644,
                'longitude' => 112.748372,
                'email' => 'polsek.genteng',
                'resources' => [
                    ['Unit Samapta 01 Polsek Genteng', 'Polisi', 5],
                    ['Unit Samapta 02 Polsek Genteng', 'Polisi', 5],
                ],
            ],

            [
                'nama' => 'Mako Rayon I Pasar Turi',
                'jenis' => 'Pemadam Kebakaran',
                'alamat' => 'Jl. Pasar Turi No. 21, Bubutan, Surabaya, Jawa Timur 60174',
                'telepon' => '031-3536346',
                'latitude' => -7.2453,
                'longitude' => 112.7345,
                'email' => 'damkar.pasarturi',
                'resources' => [
                    ['Unit Pemadam Kebakaran Rayon I Mobil Kebakaran Water Mist', 'Pemadam Kebakaran', 12],
                    ['Unit Pemadam Kebakaran Rayon I Mobil Kebakaran 5000', 'Pemadam Kebakaran', 12],
                    ['Unit Pemadam Kebakaran Rayon I Mobil Kebakaran 10000', 'Pemadam Kebakaran', 12],
                    ['Unit Pemadam Kebakaran Rayon I Mobil Water Supply 5000', 'Pemadam Kebakaran', 11],
                    ['Unit Pemadam Kebakaran Rayon I Mobil Water Supply System 3000 (1)', 'Pemadam Kebakaran', 11],
                    ['Unit Pemadam Kebakaran Rayon I Mobil Water Supply System 3000 (2)', 'Pemadam Kebakaran', 11],
                ],
            ],

            [
                'nama' => 'Ambulans RSUD dr. Mohamad Soewandhie',
                'jenis' => 'Ambulans Rumah Sakit',
                'alamat' => 'Jl. Tambak Rejo No. 45-47, Simokerto, Surabaya, Jawa Timur 60142',
                'telepon' => '031-3717141',
                'latitude' => -7.248739,
                'longitude' => 112.757629,
                'email' => 'ambulans.soewandhie',
                'resources' => [
                    ['Ambulans RSUD dr. Mohamad Soewandhie 01', 'Ambulans', 3],
                    ['Ambulans RSUD dr. Mohamad Soewandhie 02', 'Ambulans', 3],
                    ['Ambulans RSUD dr. Mohamad Soewandhie 03', 'Ambulans', 3],
                    ['Ambulans RSUD dr. Mohamad Soewandhie 04', 'Ambulans', 3],
                ],
            ],
        ];

        // ==========================================
        // DATA RUMAH SAKIT LIMA WILAYAH
        // ==========================================

        $hospitals = [

            // Surabaya Utara
            [
                'nama' => 'RS PHC Surabaya',
                'alamat' => 'Jl. Prapat Kurung Selatan No. 1, Perak Utara, Surabaya, Jawa Timur 60165',
                'telepon' => '031-3294801-03',
                'latitude' => -7.209724,
                'longitude' => 112.7356839,
                'kapasitas' => 216,
                'kapasitas_tersedia' => 150,
                'email' => 'rs.phc',
            ],

            // Surabaya Selatan
            [
                'nama' => 'RS Bhayangkara TK II H.S. Samsoeri Mertojoso',
                'alamat' => 'Jl. Ahmad Yani No. 116, Ketintang, Gayungan, Surabaya, Jawa Timur 60231',
                'telepon' => '031-8292227',
                'latitude' => -7.3244322,
                'longitude' => 112.7297488,
                'kapasitas' => 205,
                'kapasitas_tersedia' => 120,
                'email' => 'rs.bhayangkara',
            ],

            // Surabaya Timur
            [
                'nama' => 'RS Umum Royal Surabaya',
                'alamat' => 'Rungkut Industri I/1, Kendangsari, Tenggilis Mejoyo, Surabaya, Jawa Timur 60292',
                'telepon' => '031-8476111',
                'latitude' => -7.328918,
                'longitude' => 112.750815,
                'kapasitas' => 198,
                'kapasitas_tersedia' => 90,
                'email' => 'rs.royal',
            ],

            // Surabaya Barat
            [
                'nama' => 'RSUD Bhakti Dharma Husada',
                'alamat' => 'Jl. Kendung No. 115-117, Sememi, Benowo, Surabaya, Jawa Timur 60198',
                'telepon' => '031-7404444',
                'latitude' => -7.255668,
                'longitude' => 112.636182,
                'kapasitas' => 215,
                'kapasitas_tersedia' => null,
                'email' => 'rs.bdh',
            ],

            // Surabaya Pusat
            [
                'nama' => 'RSUD dr. Mohamad Soewandhie',
                'alamat' => 'Jl. Tambak Rejo No. 45-47, Simokerto, Surabaya, Jawa Timur 60142',
                'telepon' => '031-3717141',
                'latitude' => -7.248739,
                'longitude' => 112.757629,
                'kapasitas' => 384,
                'kapasitas_tersedia' => null,
                'email' => 'rs.soewandhie',
            ],
        ];

        // ==========================================
        // PROSES PENYIMPANAN MASTER DATA
        // ==========================================

        DB::transaction(function () use ($agencies, $hospitals) {

            $password = Hash::make('Demo12345!');

            // Simpan lokasi, instansi, resource, dan akun instansi.
            foreach ($agencies as $agency) {

                $lokasi = Lokasi::firstOrCreate(
                    [
                        'alamat' => $agency['alamat'],
                        'latitude' => $agency['latitude'],
                        'longitude' => $agency['longitude'],
                    ]
                );

                $instansi = Instansi::firstOrCreate(
                    [
                        'nama_instansi' => $agency['nama'],
                    ],
                    [
                        'jenis_instansi' => $agency['jenis'],
                        'alamat' => $agency['alamat'],
                        'no_telp' => $agency['telepon'],
                        'lokasi_id' => $lokasi->lokasi_id,
                    ]
                );

                if (!$instansi->lokasi_id) {
                    $instansi->update([
                        'lokasi_id' => $lokasi->lokasi_id,
                    ]);
                }

                foreach ($agency['resources'] as $resource) {

                    Resource::firstOrCreate(
                        [
                            'instansi_id' => $instansi->instansi_id,
                            'nama_resource' => $resource[0],
                        ],
                        [
                            'lokasi_id' => $instansi->lokasi_id,
                            'jenis_resource' => $resource[1],
                            'kapasitas_personel' => $resource[2],
                            'lokasi' => $agency['nama'],
                            'status_ketersediaan' => Resource::STATUS_TERSEDIA,
                        ]
                    );
                }

                Pengguna::firstOrCreate(
                    [
                        'email' => $agency['email'] . '@emergencychain.test',
                    ],
                    [
                        'nama' => 'Petugas ' . $agency['nama'],
                        'no_telp' => $agency['telepon'],
                        'password' => $password,
                        'role' => 'instansi',
                        'instansi_id' => $instansi->instansi_id,
                    ]
                );
            }

            // Simpan rumah sakit dan akun rumah sakit.
            foreach ($hospitals as $hospital) {

                $rumahSakit = RumahSakit::firstOrCreate(
                    [
                        'nama_rs' => $hospital['nama'],
                    ],
                    [
                        'alamat' => $hospital['alamat'],
                        'latitude' => $hospital['latitude'],
                        'longitude' => $hospital['longitude'],
                        'kapasitas' => $hospital['kapasitas'],
                        'kapasitas_tersedia' => $hospital['kapasitas_tersedia'],
                        'status' => 'aktif',
                    ]
                );

                Pengguna::firstOrCreate(
                    [
                        'email' => $hospital['email'] . '@emergencychain.test',
                    ],
                    [
                        'nama' => 'Petugas ' . $hospital['nama'],
                        'no_telp' => $hospital['telepon'],
                        'password' => $password,
                        'role' => 'rumah_sakit',
                        'rumah_sakit_id' => $rumahSakit->rumah_sakit_id,
                    ]
                );
            }
        });

        $this->command?->info(
            'Master data lima wilayah Surabaya berhasil diproses.'
        );
    }
}
