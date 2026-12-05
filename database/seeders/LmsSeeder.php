<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Material;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LmsSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mit.id'],
            [
                'name' => 'Admin Instruktur MIT',
                'username' => 'admin',
                'role' => 'admin',
                'phone' => '081234567890',
                'institution' => 'PT. Teknologi Multi Sistem',
                'interest' => 'AI, Fullstack Engineering & Kurikulum',
                'bio' => 'Instruktur dan pengelola kurikulum pelatihan bimbingan teknologi MIT.',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'peserta@mit.id'],
            [
                'name' => 'Peserta Pelatihan MIT',
                'username' => 'peserta',
                'role' => 'peserta',
                'phone' => '089876543210',
                'institution' => 'SMKN 1 Ciamis',
                'interest' => 'Artificial Intelligence & Web Development',
                'bio' => 'Peserta program bimbingan teknologi dan bootcamp MIT.',
                'password' => Hash::make('password'),
            ]
        );

        $courses = [
            [
                'title' => 'Dasar-Dasar AI & Manfaatnya di Kehidupan Sehari-Hari',
                'slug' => 'dasar-ai-dan-manfaatnya',
                'category' => 'Bimbingan Teknologi',
                'level' => 'Pemula (Umum)',
                'instructor_name' => 'Tim Instruktur MIT',
                'description' => 'Pelatihan pengenalan kecerdasan buatan (Artificial Intelligence) untuk masyarakat umum dan pelajar: cara kerja dasar, contoh penggunaan sehari-hari, hingga tips memanfaatkannya secara produktif dan aman.',
                'duration_hours' => 8,
                'topics' => [
                    [
                        'order' => 1,
                        'title' => 'Topik 1: Mengenal Apa Itu Kecerdasan Buatan (AI)',
                        'summary' => 'Memahami konsep dasar AI dengan bahasa sederhana tanpa harus jago coding.',
                        'materials' => [
                            [
                                'order' => 1,
                                'title' => 'Apa Itu AI dan Bagaimana Cara Kerjanya?',
                                'type' => 'article',
                                'duration_minutes' => 15,
                                'content' => "<h3>Pengertian Sederhana AI</h3><p><strong>Artificial Intelligence (AI)</strong> adalah teknologi komputer yang dirancang untuk meniru kemampuan manusia dalam belajar, mengenali pola, dan mengambil keputusan.</p><ul><li><strong>Belajar dari Data:</strong> AI dilatih menggunakan jutaan contoh gambar, teks, atau suara.</li><li><strong>Mengenali Pola:</strong> Dari contoh tersebut, AI bisa menebak jawaban atau memberi rekomendasi yang relevan.</li><li><strong>Bukan Sihir:</strong> AI bekerja berdasarkan perhitungan matematika dan data, bukan perasaan.</li></ul>",
                            ],
                            [
                                'order' => 2,
                                'title' => 'Perbedaan AI Tradisional dan AI Generatif',
                                'type' => 'video',
                                'duration_minutes' => 15,
                                'content' => "<h3>AI yang Menganalisis vs AI yang Mencipta</h3><p>Saat ini kita mengenal dua jenis AI yang paling sering ditemui:</p><ul><li><strong>AI Analitik:</strong> Memprediksi cuaca, menyaring spam email, atau merekomendasikan video di media sosial.</li><li><strong>AI Generatif:</strong> Mampu membuat teks, merangkum dokumen, membuat gambar, hingga membantu menyusun ide tulisan.</li></ul>",
                            ],
                        ],
                    ],
                    [
                        'order' => 2,
                        'title' => 'Topik 2: Manfaat AI dalam Kehidupan Sehari-Hari',
                        'summary' => 'Contoh nyata penggunaan AI di rumah, sekolah, pekerjaan, dan aktivitas harian.',
                        'materials' => [
                            [
                                'order' => 1,
                                'title' => 'AI untuk Produktivitas Kerja & Belajar',
                                'type' => 'article',
                                'duration_minutes' => 20,
                                'content' => "<h3>Asisten Pribadi Digital</h3><p>AI sangat membantu mempercepat tugas sehari-hari, seperti:</p><ul><li>Merangkum materi pelajaran atau rapat yang panjang menjadi poin-poin inti.</li><li>Menerjemahkan bahasa asing secara instan saat membaca artikel atau bepergian.</li><li>Menyusun draf email, jadwal harian, dan ide presentasi dengan lebih cepat.</li></ul>",
                            ],
                            [
                                'order' => 2,
                                'title' => 'AI di Aplikasi Harian (Maps, Belanja & Kesehatan)',
                                'type' => 'modul',
                                'duration_minutes' => 15,
                                'content' => "<h3>AI yang Sudah Kita Pakai Setiap Hari</h3><p>Tanpa disadari, kita sudah sering memakai AI saat:</p><ul><li>Mencari rute tercepat bebas macet di aplikasi peta.</li><li>Mendapat rekomendasi produk atau film sesuai selera.</li><li>Menggunakan fitur buka kunci wajah (Face Unlock) di smartphone.</li></ul>",
                            ],
                        ],
                    ],
                    [
                        'order' => 3,
                        'title' => 'Topik 3: Etika & Cara Bijak Menggunakan AI',
                        'summary' => 'Menjaga privasi data, mengecek kebenaran informasi, dan menghindari ketergantungan.',
                        'materials' => [
                            [
                                'order' => 1,
                                'title' => 'Tips Aman & Cerdas Memanfaatkan AI',
                                'type' => 'article',
                                'duration_minutes' => 15,
                                'content' => "<h3>Gunakan AI Sebagai Alat Bantu, Bukan Pengganti Pikiran</h3><ul><li><strong>Cek Fakta (Fact-Check):</strong> AI bisa saja salah atau mengarang jawaban; selalu verifikasi informasi penting.</li><li><strong>Jaga Privasi:</strong> Jangan memasukkan data sensitif seperti NIK, password, atau nomor rekening ke chatbot AI publik.</li><li><strong>Tetap Kritis:</strong> Jadikan AI sebagai rekan diskusi untuk mempercepat kerja, bukan untuk menyalin mentah-mentah.</li></ul>",
                            ],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Literasi Digital & Keamanan Data untuk Pemula',
                'slug' => 'literasi-digital-dan-keamanan-data',
                'category' => 'Pelatihan',
                'level' => 'Pemula (Umum)',
                'instructor_name' => 'Tim Edukasi MIT',
                'description' => 'Pelatihan praktis menjaga keamanan akun, mengenali penipuan online (phishing), dan mengelola data pribadi di era digital.',
                'duration_hours' => 6,
                'topics' => [
                    [
                        'order' => 1,
                        'title' => 'Topik 1: Mengenali Ancaman Digital Sehari-Hari',
                        'summary' => 'Memahami modus penipuan link palsu, OTP, dan cara melindungi akun.',
                        'materials' => [
                            [
                                'order' => 1,
                                'title' => 'Waspada Phishing & Pencurian OTP',
                                'type' => 'article',
                                'duration_minutes' => 15,
                                'content' => "<h3>Jangan Pernah Bagikan Kode OTP</h3><p>Pelaku penipuan sering menyamar sebagai pihak resmi lewat pesan singkat atau link palsu. Selalu periksa alamat domain dan aktifkan verifikasi dua langkah (2FA).</p>",
                            ],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Produktivitas Kerja dengan Google Workspace & Cloud',
                'slug' => 'produktivitas-google-workspace-cloud',
                'category' => 'Bootcamp',
                'level' => 'Umum',
                'instructor_name' => 'Tim Instruktur MIT',
                'description' => 'Mengoptimalkan Docs, Sheets, Drive, dan kolaborasi tim secara online untuk mempercepat pekerjaan kantor maupun tugas sekolah.',
                'duration_hours' => 10,
                'topics' => [
                    [
                        'order' => 1,
                        'title' => 'Topik 1: Kolaborasi Dokumen & Manajemen File Cloud',
                        'summary' => 'Mengatur folder Drive, hak akses, dan kerja tim real-time.',
                        'materials' => [
                            [
                                'order' => 1,
                                'title' => 'Manajemen File & Berbagi Akses yang Aman',
                                'type' => 'article',
                                'duration_minutes' => 15,
                                'content' => "<h3>Kerja Rapi Tanpa Kirim Ulang File</h3><p>Dengan penyimpanan cloud, seluruh tim dapat mengedit dokumen yang sama secara bersamaan dan melacak riwayat perubahan dengan mudah.</p>",
                            ],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($courses as $courseData) {
            $topics = $courseData['topics'];
            unset($courseData['topics']);

            $course = Course::updateOrCreate(['slug' => $courseData['slug']], $courseData);

            foreach ($topics as $topicData) {
                $materials = $topicData['materials'];
                unset($topicData['materials']);

                $topic = Topic::updateOrCreate(
                    ['course_id' => $course->id, 'order' => $topicData['order']],
                    $topicData + ['course_id' => $course->id]
                );

                foreach ($materials as $materialData) {
                    Material::updateOrCreate(
                        ['topic_id' => $topic->id, 'order' => $materialData['order']],
                        $materialData + ['topic_id' => $topic->id]
                    );
                }
            }
        }
    }
}
