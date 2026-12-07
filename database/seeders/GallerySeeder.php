<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galleries = [
            [
                'title' => 'Taman Indoor Tropis GIOI Menteng',
                'category' => 'Interior',
                'caption' => 'Suasana dining hangat dengan pencahayaan alami dan sentuhan arsitektur kolonial modern di Menteng.',
                'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Bar Koktail Modern GIOI Senopati',
                'category' => 'Ambience',
                'caption' => 'Sudut bar kontemporer di outlet perdana Senopati untuk bersantai selepas jam kerja.',
                'image' => 'https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Sajian Signature Asian Fusion',
                'category' => 'Culinary',
                'caption' => 'Perpaduan daging pilihan dan bumbu rempah khas Asia Tenggara yang disajikan hangat.',
                'image' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Sunset Dining Kuta Bali',
                'category' => 'Ambience',
                'caption' => 'Pemandangan pantai Kuta langsung dari area makan GIOI Ocean Gourmet.',
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Arsitektur Ruang Kopi GIOI Cafe IDD',
                'category' => 'Interior',
                'caption' => 'Desain minimalis estetik di Indonesia Design District PIK 2 untuk bekerja dan bertemu klien.',
                'image' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title' => 'Private Banquet & Celebration',
                'category' => 'Events',
                'caption' => 'Penataan meja jamuan malam privat untuk perayaan ulang tahun dan gala dinner.',
                'image' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=80',
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::updateOrCreate(['title' => $gallery['title']], $gallery);
        }
    }
}
