<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    /**
     * Data contoh program studi D3 Kebidanan.
     */
    public function run(): void
    {
        StudyProgram::updateOrCreate(
            ['slug' => 'diploma-iii-d3-kebidanan'],
            [
                'nama' => 'Diploma III (D3) Kebidanan',
                'jenjang' => 'D3',
                'gelar' => 'Ahli Madya Kebidanan (A.Md.Keb.)',
                'masa_studi' => '6 semester (3 tahun)',
                'akreditasi' => 'Baik Sekali',
                'sk' => 'SK LAM-PTKes No. 0412/2025',
                'deskripsi' => implode("\n\n", [
                    'Program Studi Diploma III Kebidanan Akademi Kebidanan Cendekia Medika menyiapkan lulusan yang mampu memberikan asuhan kebidanan kepada ibu, bayi, dan keluarga secara aman, etis, dan berbasis bukti.',
                    'Kurikulum memadukan 60% praktik laboratorium dan klinik serta 40% teori kebidanan. Mahasiswi belajar melalui simulasi kasus, praktik di lahan mitra, serta kegiatan pengabdian masyarakat sejak semester awal.',
                ]),
                'keunggulan' => [
                    [
                        'ikon' => 'pregnant_woman',
                        'judul' => 'Asuhan Kebidanan Komprehensif',
                        'deskripsi' => 'Asuhan kehamilan, persalinan normal, masa nifas, bayi baru lahir, serta KB berbasis bukti ilmiah.',
                    ],
                    [
                        'ikon' => 'clinical_notes',
                        'judul' => 'Praktik Klinik Rumah Sakit & PMB',
                        'deskripsi' => 'Penempatan praktik di RSUD, Puskesmas PONED, dan Praktik Mandiri Bidan mitra.',
                    ],
                    [
                        'ikon' => 'verified',
                        'judul' => 'Sertifikasi Kompetensi',
                        'deskripsi' => 'Pembekalan Midwifery Update, Resusitasi Neonatus, dan Pijat Bayi untuk lulusan siap kerja.',
                    ],
                    [
                        'ikon' => 'school',
                        'judul' => 'Beasiswa Prestasi & KIP Kuliah',
                        'deskripsi' => 'Keringanan biaya pendidikan dari Yayasan Cendekia Medika serta beasiswa pemerintah.',
                    ],
                ],
                'kompetensi' => [
                    'Memberikan asuhan kebidanan komprehensif pada masa kehamilan, bersalin, nifas, dan bayi baru lahir.',
                    'Melakukan deteksi dini komplikasi kehamilan serta rujukan tepat waktu.',
                    'Memberikan edukasi kesehatan reproduksi, gizi, imunisasi, dan keluarga berencana.',
                    'Menerapkan komunikasi efektif, etika profesi, dan keselamatan pasien dalam praktik kebidanan.',
                    'Mendokumentasikan asuhan secara akurat dan melakukan pencatatan pelaporan kesehatan.',
                    'Berkolaborasi dalam tim multidisiplin di fasilitas pelayanan kesehatan dan komunitas.',
                ],
                'prospek' => [
                    'Bidan di rumah sakit, puskesmas, klinik bersalin, dan praktik mandiri bidan.',
                    'Bidan desa dan pengelola posyandu serta program kesehatan ibu dan anak.',
                    'Tenaga pendidik pendamping praktik atau konselor menyusui dan kesehatan reproduksi.',
                    'Pengelola layanan kesehatan ibu dan anak pada lembaga pemerintah maupun swasta.',
                    'Melanjutkan studi ke jenjang pendidikan profesi bidan atau sarjana kesehatan.',
                ],
                'catatan_pmb' => 'Informasi penerimaan mahasiswa baru tahun akademik 2027/2028 disampaikan melalui pengumuman resmi kampus. Pendaftaran daring tidak tersedia pada portal ini.',
                'gambar' => 'hero_midwifery_students.jpg',
                'status' => StudyProgram::STATUS_PUBLISHED,
                'urutan' => 1,
            ]
        );
    }
}
