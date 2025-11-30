<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID'); // Indonesian locale
        $categories = Category::all();
        $admins = User::where('role', 'admin')->get();

        // Clear existing news
        News::query()->delete();

        // Indonesian article templates for each category
        $articleTemplates = [
            'Prestasi' => [
                [
                    'title' => 'Tim Robotik SMK TI BADUNG Raih Juara Nasional',
                    'content' => '<p>Tim robotik SMK TI BADUNG berhasil meraih juara pertama dalam kompetisi Robotik Nasional yang diselenggarakan di Jakarta. Tim yang terdiri dari 5 siswa kelas XI ini berhasil mengalahkan 50 tim dari berbagai sekolah di Indonesia.</p><p>Robot yang mereka buat menggunakan teknologi IoT dan kecerdasan buatan untuk navigasi otomatis. "Kami sangat bangga dengan pencapaian siswa-siswa kami. Ini membuktikan bahwa pendidikan teknologi di SMK TI BADUNG sudah sesuai dengan perkembangan zaman," ujar Kepala Sekolah.</p><p>Kompetisi ini diikuti oleh ratusan tim dari seluruh Indonesia dengan kategori robot line follower, soccer robot, dan robot pemadam api. Tim SMK TI BADUNG berhasil menyabet juara pertama untuk kategori robot soccer.</p>'
                ],
                [
                    'title' => 'Siswa SMK TI BADUNG Menang Lomba Web Design Provinsi',
                    'content' => '<p>Dua siswa SMK TI BADUNG berhasil meraih juara dalam lomba web design tingkat provinsi Bali. Karya mereka berjudul "Digital Heritage Bali" mendapat penghargaan tertinggi dari dewan juri.</p><p>Website yang mereka buat menampilkan warisan budaya Bali dalam format digital interaktif. Menggunakan teknologi modern seperti Progressive Web App dan responsive design, website ini dapat diakses melalui berbagai perangkat.</p><p>"Para siswa kami tidak hanya belajar teori, tapi juga langsung praktek membuat project nyata. Ini adalah bukti bahwa kurikulum yang kami terapkan sangat relevan dengan kebutuhan industri," kata guru pembimbing.</p>'
                ],
                [
                    'title' => 'Tim Programming SMK TI BADUNG Juara Kompetisi Nasional',
                    'content' => '<p>Tim programming SMK TI BADUNG berhasil meraih juara kedua dalam ajang Indonesia ICT Award 2024. Kompetisi ini diikuti oleh ratusan tim dari berbagai universitas dan sekolah vokasi di Indonesia.</p><p>Mereka mengembangkan aplikasi mobile untuk membantu petani dalam memprediksi cuaca dan harga komoditas. Aplikasi ini menggunakan machine learning untuk memberikan rekomendasi tanam yang akurat.</p><p>"Ini adalah pencapaian luar biasa. Siswa-siswa kami mampu bersaing dengan mahasiswa universitas. Kami akan terus mendukung pengembangan bakat siswa di bidang teknologi," ujar wakil kepala sekolah bidang kurikulum.</p>'
                ]
            ],
            'Kegiatan Sekolah' => [
                [
                    'title' => 'SMK TI BADUNG Gelar Upacara Hari Kemerdekaan',
                    'content' => '<p>SMK TI BADUNG menggelar upacara bendera dalam rangka memperingati Hari Ulang Tahun Kemerdekaan Republik Indonesia ke-79. Upacara berlangsung khidmat di halaman sekolah dengan diikuti oleh seluruh siswa, guru, dan staf.</p><p>Upacara dipimpin langsung oleh Kepala Sekolah sebagai inspektur upacara. Dalam sambutannya, beliau menekankan pentingnya pendidikan teknologi untuk memajukan bangsa. "Teknologi adalah kunci kemajuan bangsa di era digital ini," katanya.</p><p>Setelah upacara, dilanjutkan dengan berbagai kegiatan seperti lomba makan kerupuk, balap karung, dan pentas seni. Acara ditutup dengan pembagian hadiah dan doorprize menarik.</p>'
                ],
                [
                    'title' => 'Workshop Coding untuk Siswa Kelas X',
                    'content' => '<p>SMK TI BADUNG menyelenggarakan workshop coding intensif untuk siswa kelas X. Workshop ini bertujuan memberikan dasar-dasar programming sebelum mereka masuk ke materi yang lebih advanced.</p><p>Materi workshop meliputi pengenalan bahasa pemrograman Python, algoritma dasar, dan pengembangan aplikasi sederhana. Peserta dibekali dengan laptop dan software programming yang diperlukan.</p><p>"Workshop ini sangat bermanfaat untuk membangun fondasi programming yang kuat. Siswa-siswa terlihat antusias dan banyak yang sudah bisa membuat program sederhana," kata instruktur workshop.</p><p>Program ini akan dilanjutkan dengan workshop lanjutan setiap bulan untuk menjaga kontinuitas pembelajaran.</p>'
                ],
                [
                    'title' => 'Kunjungan Industri ke PT. Teknologi Nusantara',
                    'content' => '<p>Siswa SMK TI BADUNG melakukan kunjungan industri ke PT. Teknologi Nusantara, salah satu perusahaan teknologi terkemuka di Bali. Kunjungan ini merupakan bagian dari program pengenalan dunia kerja.</p><p>Selama kunjungan, siswa mendapat penjelasan tentang proses pengembangan software, manajemen project, dan kultur perusahaan. Mereka juga berkesempatan melihat langsung bagaimana tim developer bekerja.</p><p>"Kunjungan ini sangat inspiratif. Siswa-siswa bisa melihat langsung bagaimana teori yang mereka pelajari diterapkan di dunia nyata," ujar guru pendamping.</p><p>PT. Teknologi Nusantara menyatakan terbuka untuk menerima siswa magang dan memberikan kesempatan kerja setelah lulus.</p>'
                ]
            ],
            'Kerjasama' => [
                [
                    'title' => 'SMK TI BADUNG MoU dengan Universitas Udayana',
                    'content' => '<p>SMK TI BADUNG menandatangani Memorandum of Understanding (MoU) dengan Universitas Udayana. Kerjasama ini mencakup program magang, joint research, dan pengembangan kurikulum bersama.</p><p>MoU ditandatangani oleh Kepala Sekolah SMK TI BADUNG dan Rektor Universitas Udayana di kampus Jimbaran. "Kerjasama ini akan memberikan manfaat besar bagi siswa dan mahasiswa dalam pengembangan kompetensi," kata rektor.</p><p>Program yang akan dikembangkan antara lain: magang mahasiswa di SMK TI BADUNG, joint workshop, dan pengembangan aplikasi bersama untuk kebutuhan masyarakat Bali.</p><p>Kerjasama ini diharapkan dapat meningkatkan kualitas pendidikan teknologi di Bali dan memberikan kontribusi nyata bagi kemajuan daerah.</p>'
                ],
                [
                    'title' => 'Kerjasama dengan Google untuk Program Developer Student Club',
                    'content' => '<p>SMK TI BADUNG mendapat kesempatan untuk bergabung dalam program Google Developer Student Club (GDSC). Program ini akan memberikan siswa akses ke teknologi terbaru dan mentorship dari expert Google.</p><p>GDSC adalah komunitas global yang didukung oleh Google untuk membantu mahasiswa dan siswa belajar teknologi. "Ini adalah kesempatan emas bagi siswa kami untuk belajar langsung dari expert dunia," kata koordinator program.</p><p>Program akan dimulai dengan workshop dasar Android development, web development, dan machine learning. Siswa juga akan dilibatkan dalam project open source dan hackathon.</p><p>Google menyediakan resource lengkap termasuk cloud credits, mentorship, dan akses ke komunitas developer global.</p>'
                ],
                [
                    'title' => 'Program Magang Bersama dengan 5 Perusahaan Teknologi',
                    'content' => '<p>SMK TI BADUNG menjalin kerjasama dengan 5 perusahaan teknologi terkemuka untuk program magang siswa. Program ini akan memberikan pengalaman kerja nyata selama 3 bulan.</p><p>Perusahaan yang terlibat adalah PT. Teknologi Nusantara, CV. Web Developer Bali, PT. Software Solution Indonesia, PT. Digital Innovation, dan PT. Tech Startup Bali.</p><p>Setiap siswa akan ditempatkan sesuai dengan kompetensi keahlian masing-masing. Siswa jurusan PPLG akan fokus pada pengembangan aplikasi, sementara siswa TJKT akan belajar networking dan server management.</p><p>"Program ini akan memberikan nilai tambah bagi siswa dan mempersiapkan mereka menghadapi dunia kerja yang kompetitif," ujar kepala sekolah.</p>'
                ]
            ],
            'Teknologi' => [
                [
                    'title' => 'SMK TI BADUNG Terapkan Sistem Absensi Digital',
                    'content' => '<p>SMK TI BADUNG resmi menerapkan sistem absensi digital menggunakan teknologi biometrik. Sistem ini menggunakan fingerprint dan RFID card untuk memudahkan proses absensi siswa dan guru.</p><p>Sistem dikembangkan oleh siswa kelas XII jurusan PPLG dengan bimbingan guru. "Ini adalah project nyata yang menggabungkan hardware dan software development," kata guru pembimbing.</p><p>Sistem ini terintegrasi dengan aplikasi mobile yang dapat diakses oleh orang tua untuk memantau kehadiran anak. Data absensi juga tersimpan dalam database cloud untuk kemudahan akses.</p><p>Penerapan sistem ini diharapkan dapat meningkatkan kedisiplinan dan efisiensi administrasi sekolah.</p>'
                ],
                [
                    'title' => 'Workshop Internet of Things (IoT) untuk Siswa',
                    'content' => '<p>SMK TI BADUNG menyelenggarakan workshop Internet of Things (IoT) dengan menghadirkan praktisi industri sebagai narasumber. Workshop diikuti oleh 100 siswa dari berbagai tingkat kelas.</p><p>Materi workshop mencakup pengenalan sensor IoT, microcontroller, dan cloud computing. Peserta mendapat hands-on training membuat prototype smart home system.</p><p>"IoT adalah teknologi masa depan. Siswa-siswa perlu memahami konsep ini sejak dini untuk menghadapi perkembangan industri 4.0," kata narasumber dari PT. IoT Solutions.</p><p>Workshop diakhiri dengan demo project siswa dan sesi tanya jawab dengan narasumber. Siswa mendapat sertifikat dan modul pembelajaran lengkap.</p>'
                ],
                [
                    'title' => 'Pengembangan Aplikasi Mobile untuk UMKM Bali',
                    'content' => '<p>Tim siswa SMK TI BADUNG mengembangkan aplikasi mobile untuk membantu UMKM di Bali memasarkan produk secara digital. Aplikasi ini dilengkapi dengan fitur e-commerce dan digital marketing.</p><p>Aplikasi dikembangkan menggunakan Flutter dan Firebase sebagai backend. Fitur utama meliputi katalog produk, sistem pembayaran digital, dan analitik penjualan.</p><p>"Aplikasi ini akan membantu UMKM Bali bersaing di era digital. Mereka bisa menjangkau lebih banyak pelanggan tanpa harus memiliki toko fisik," kata project manager siswa.</p><p>Aplikasi akan diluncurkan dalam waktu dekat dan diharapkan dapat memberikan kontribusi nyata bagi perekonomian Bali.</p>'
                ]
            ],
            'Pengumuman' => [
                [
                    'title' => 'Pendaftaran Siswa Baru Tahun Ajaran 2025/2026 Dibuka',
                    'content' => '<p>SMK TI BADUNG membuka pendaftaran siswa baru untuk tahun ajaran 2025/2026. Pendaftaran dapat dilakukan secara online melalui website resmi sekolah mulai tanggal 1 Desember 2024.</p><p>Kompetensi keahlian yang tersedia: Pengembangan Perangkat Lunak dan Gim (PPLG), Teknik Jaringan Komputer dan Telekomunikasi (TJKT), Desain Komunikasi Visual (DKV), dan Broadcasting serta Perfilman.</p><p>Persyaratan pendaftaran: ijazah SMP/sederajat, rapor semester 1-5, surat keterangan sehat, pas foto 3x4, dan kartu keluarga. Biaya pendaftaran sebesar Rp 250.000.</p><p>Jadwal penting: pendaftaran online (1 Des - 31 Jan), tes seleksi (15 Feb), pengumuman hasil (28 Feb), dan daftar ulang (1-15 Mar). Informasi lengkap dapat diakses di www.smktibadung.sch.id.</p>'
                ],
                [
                    'title' => 'Jadwal Ujian Akhir Semester Genap 2024/2025',
                    'content' => '<p>Berikut adalah jadwal ujian akhir semester genap tahun ajaran 2024/2025 untuk SMK TI BADUNG. Siswa diminta mempersiapkan diri dengan baik dan mematuhi tata tertib ujian.</p><p>Jadwal ujian: 15-25 Juni 2025 untuk kelas X dan XI, 1-10 Juli 2025 untuk kelas XII. Ujian teori dimulai pukul 07.30 WIB dan ujian praktik pukul 08.00 WIB.</p><p>Tata tertib ujian: siswa wajib hadir 30 menit sebelum ujian dimulai, membawa alat tulis lengkap, dan menjaga ketertiban selama ujian berlangsung. Pelanggaran tata tertib akan dikenai sanksi sesuai peraturan sekolah.</p><p>Siswa yang sakit dapat mengikuti ujian susulan dengan membawa surat keterangan dokter. Informasi lebih lanjut dapat ditanyakan ke wali kelas masing-masing.</p>'
                ],
                [
                    'title' => 'Libur Semester dan Kegiatan Pengembangan Diri',
                    'content' => '<p>SMK TI BADUNG akan melaksanakan libur semester genap selama 2 minggu mulai tanggal 26 Juni hingga 7 Juli 2025. Selama libur, sekolah tetap menyediakan program pengembangan diri untuk siswa yang berminat.</p><p>Program yang tersedia: kursus bahasa Inggris intensif, workshop digital marketing, pelatihan desain grafis, dan bootcamp programming. Semua program bersifat sukarela dan gratis untuk siswa SMK TI BADUNG.</p><p>Pendaftaran program pengembangan diri dapat dilakukan melalui aplikasi sekolah mulai tanggal 1 Juni 2025. Kuota terbatas, sehingga segera daftar untuk mendapatkan tempat.</p><p>Selama libur semester, kantor administrasi tetap buka untuk keperluan penting. Siswa dapat menghubungi nomor darurat sekolah jika ada keperluan mendadak.</p>'
                ]
            ],
            'Kegiatan Siswa' => [
                [
                    'title' => 'Pembentukan Klub Coding SMK TI BADUNG',
                    'content' => '<p>SMK TI BADUNG membentuk klub coding untuk mengakomodasi minat siswa dalam programming di luar jam pelajaran. Klub ini akan menjadi wadah bagi siswa yang ingin mendalami teknologi lebih dalam.</p><p>Klub coding akan mengadakan pertemuan rutin setiap minggu dengan materi mulai dari algoritma dasar hingga pengembangan aplikasi web dan mobile. Pembina klub adalah guru-guru berpengalaman di bidang programming.</p><p>"Klub ini akan membantu siswa mengembangkan skill programming yang lebih advanced. Mereka bisa membuat project nyata dan berpartisipasi dalam kompetisi programming," kata ketua klub.</p><p>Pendaftaran klub coding masih dibuka. Siswa yang berminat dapat mendaftar melalui form online atau langsung ke ruang OSIS.</p>'
                ],
                [
                    'title' => 'Lomba Karya Tulis Ilmiah Tingkat Kabupaten',
                    'content' => '<p>Siswa SMK TI BADUNG berhasil meraih juara harapan dalam lomba karya tulis ilmiah tingkat kabupaten Badung. Tema lomba adalah "Teknologi Digital untuk Pembangunan Berkelanjutan".</p><p>Karya tulis yang berjudul "Sistem IoT untuk Pertanian Organik" berhasil menyisihkan 30 karya lainnya. Penulis adalah siswa kelas XI jurusan TJKT yang dibimbing oleh guru fisika.</p><p>"Ini adalah pencapaian luar biasa. Siswa kami mampu menggabungkan pengetahuan teknologi dengan isu lingkungan," kata guru pembimbing.</p><p>Sekolah akan terus mendorong siswa untuk aktif dalam berbagai kompetisi akademik dan non-akademik untuk mengembangkan potensi mereka.</p>'
                ],
                [
                    'title' => 'Kunjungan ke Museum Teknologi Jakarta',
                    'content' => '<p>Siswa SMK TI BADUNG melakukan study tour ke Museum Teknologi Jakarta dalam rangka memperluas wawasan tentang sejarah teknologi Indonesia. Kunjungan ini diikuti oleh 50 siswa kelas XI.</p><p>Museum menampilkan berbagai koleksi teknologi mulai dari zaman penjajahan hingga era digital saat ini. Siswa mendapat penjelasan tentang perkembangan telekomunikasi dan komputer di Indonesia.</p><p>"Kunjungan ini sangat inspiratif. Siswa-siswa bisa melihat langsung bagaimana teknologi berkembang di Indonesia," kata guru pendamping.</p><p>Program study tour ini akan dilanjutkan dengan kunjungan ke perusahaan teknologi dan pusat riset untuk memberikan pengalaman belajar yang lebih komprehensif.</p>'
                ]
            ]
        ];

        // Create exactly 3 articles per category with Indonesian content
        foreach ($categories as $category) {
            $categoryArticles = $articleTemplates[$category->name] ?? [];

            // Ensure we have exactly 3 articles per category
            if (count($categoryArticles) < 3) {
                // If not enough templates, skip this category or handle error
                continue;
            }

            for ($i = 0; $i < 3; $i++) {
                $articleData = $categoryArticles[$i];

                $publishedAt = now()->subDays(rand(1, 30));

                News::create([
                    'title' => $articleData['title'],
                    'slug' => Str::slug($articleData['title']) . '-' . ($i + 1),
                    'excerpt' => Str::limit(strip_tags($articleData['content']), 150),
                    'content' => $articleData['content'],
                    'featured_image' => null,
                    'image_alt' => $articleData['title'],
                    'category_id' => $category->id,
                    'author_id' => $admins->random()->id,
                    'created_by' => $admins->random()->id,
                    'status' => 'published',
                    'published_at' => $publishedAt,
                    'views_count' => rand(10, 300),
                    'likes_count' => rand(5, 50),
                    'shares_count' => rand(2, 25),
                    'comments_count' => rand(0, 15),
                    'reading_time' => rand(2, 6),
                    'is_featured' => rand(0, 5) == 1,
                    'is_breaking' => false,
                    'allow_comments' => true,
                    'meta_title' => $articleData['title'],
                    'meta_description' => Str::limit(strip_tags($articleData['content']), 160),
                    'meta_keywords' => implode(', ', array_slice(explode(' ', Str::lower($articleData['title'])), 0, 8)),
                ]);
            }
        }

        $this->command->info('News articles seeded successfully! Created 3 articles per category with empty images.');
    }
}
