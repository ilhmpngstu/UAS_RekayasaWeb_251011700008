<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'GIOI Ocean Gourmet Bali Hadirkan Pengalaman Bersantap Tepi Pantai Kuta',
                'slug' => 'gioi-ocean-gourmet-bali-tepi-pantai-kuta',
                'category' => 'Berita',
                'excerpt' => 'Destinasi kuliner terbaru GIOI Group di Discovery Mall Bali memadukan sajian Southeast Asian fusion dengan panorama matahari terbenam Kuta.',
                'content' => "GIOI Group resmi memperluas jangkauan kulinernya ke Pulau Dewata melalui pembukaan GIOI Ocean Gourmet di kawasan Beach Front Discovery Mall, Kuta, Bali.\n\nDengan kapasitas hingga 224 tamu, outlet ini dirancang untuk menghadirkan suasana tropis yang elegan sekaligus hangat. Para tamu dapat menikmati hidangan laut segar dan menu signature GIOI sambil menyaksikan pertunjukan tari budaya Bali serta atraksi fire dance di akhir pekan.\n\nKehadiran GIOI Ocean Gourmet menjadi tonggak penting visi Anthony Sadeli untuk membawa kehangatan hospitality Indonesia ke destinasi wisata kelas dunia.",
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
                'author_name' => 'Tim Redaksi GIOI',
                'published_at' => '2026-10-10',
                'is_published' => true,
            ],
            [
                'title' => 'Merayakan Perjalanan Kuliner Asia Tenggara Sejak 2016 di Senopati',
                'slug' => 'perjalanan-kuliner-asia-tenggara-sejak-2016',
                'category' => 'Kuliner',
                'excerpt' => 'Mengenal filosofi di balik hidangan comfort food GIOI yang berawal dari satu outlet intim di Jakarta Selatan hingga berkembang menjadi enam brand.',
                'content' => "Berawal dari satu restoran di Jalan Senopati pada tahun 2016, GIOI lahir dari keinginan sederhana: mengangkat cita rasa masakan rumahan Asia Tenggara ke panggung fine casual dining.\n\nSetiap menu di GIOI diracik menggunakan rempah segar pilihan yang dipadukan dengan teknik memasak modern. Mulai dari kecombrang, serai, hingga sambal Nusantara menjadi bintang utama yang memikat pelanggan lintas generasi.\n\nKini, perjalanan tersebut terus berlanjut melalui berbagai konsep brand seperti GIOI Cafe, The Brassey, Shabu Baru, dan pelestarian kuliner legendaris Sinar Mandala.",
                'image' => 'https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?auto=format&fit=crop&w=1200&q=80',
                'author_name' => 'Anthony Sadeli',
                'published_at' => '2026-09-25',
                'is_published' => true,
            ],
            [
                'title' => 'Panduan Memilih Venue Private Event dan Corporate Gathering di Jakarta',
                'slug' => 'panduan-venue-private-event-corporate-gathering',
                'category' => 'Event',
                'excerpt' => 'Dari taman indoor tropis di Menteng hingga panorama padang golf di The Brassey PIK, temukan ruang acara terbaik untuk momen penting Anda.',
                'content' => "Menyelenggarakan acara perusahaan maupun perayaan keluarga membutuhkan perpaduan antara lokasi strategis, tata ruang fleksibel, dan sajian kuliner yang berkesan.\n\nGIOI Menteng menawarkan area dining luas berkapasitas 200 pax dengan nuansa taman tropis yang asri. Sementara itu, The Brassey di Sedayu Indo Golf PIK menghadirkan kemegahan plafon tinggi dan pemandangan hijau padang golf untuk jamuan eksklusif hingga 300 tamu.\n\nTim banquet dan event specialist kami siap membantu merancang susunan menu khusus sesuai kebutuhan acara Anda.",
                'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80',
                'author_name' => 'GIOI Event Team',
                'published_at' => '2026-09-12',
                'is_published' => true,
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(['slug' => $article['slug']], $article);
        }
    }
}
