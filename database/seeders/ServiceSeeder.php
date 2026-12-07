<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Cakes and Hampers',
                'slug' => 'cakes-and-hampers',
                'category' => 'Cakes & Hampers',
                'price' => 'Mulai Rp 350.000',
                'description' => 'Kreasi kue premium dan hampers musiman elegan yang dikurasi khusus untuk hadiah korporat, perayaan hari raya, dan momen spesial keluarga.',
                'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => true,
            ],
            [
                'name' => 'Banquet and Catering',
                'slug' => 'banquet-and-catering',
                'category' => 'Catering & Banquet',
                'price' => 'Mulai Rp 275.000 / Pax',
                'description' => 'Layanan jamuan makan prasmanan dan katering berstandar bintang lima untuk rapat direksi, konferensi, hingga acara keluarga berskala besar.',
                'image' => 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => true,
            ],
            [
                'name' => 'Live Events & Cultural Performance',
                'slug' => 'live-events-cultural-performance',
                'category' => 'Event & Hiburan',
                'price' => 'Paket Custom',
                'description' => 'Kurasi hiburan musik akustik, DJ set, hingga pertunjukan tari budaya dan fire dance eksklusif di outlet pilihan GIOI Group.',
                'image' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => true,
            ],
            [
                'name' => 'Private Event Space & Venue',
                'slug' => 'private-event-space-venue',
                'category' => 'Event Space',
                'price' => 'Mulai Rp 15.000.000',
                'description' => 'Penyewaan ruang privat dan venue multifungsi untuk intimate wedding, ulang tahun, product launch, dan gathering perusahaan.',
                'image' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => true,
            ],
            [
                'name' => 'GIOI Signature Crispy Duck',
                'slug' => 'gioi-signature-crispy-duck',
                'category' => 'Signature Menu',
                'price' => 'Rp 295.000',
                'description' => 'Hidangan ikonis GIOI berupa bebek goreng renyah berpadu bumbu rempah khas Asia Tenggara, disajikan dengan sambal matah dan nasi kecombrang.',
                'image' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80',
                'is_featured' => false,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
