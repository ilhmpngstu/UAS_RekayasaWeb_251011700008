<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanyProfile::updateOrCreate(
            ['email' => 'partnership@gioigroup.com'],
            [
                'company_name' => 'GIOI GROUP',
                'tagline' => 'Restaurant & Lifestyle Group • Est. 2016',
                'founded_year' => '2016',
                'founder_name' => 'Anthony Sadeli',
                'founder_title' => 'Founder & CEO, GIOI Group',
                'hero_title' => 'A Symphony of Taste, Where Every Bite Tells a Story.',
                'hero_subtitle' => 'Menghadirkan kehangatan cita rasa Asia Tenggara dan eksplorasi kuliner global melalui pengalaman bersantap istimewa di Jakarta, Surabaya, dan Bali.',
                'about_description' => "Pada tahun 2016, Anthony Sadeli menyalakan percikan kuliner baru di Indonesia dengan mendirikan GIOI. Berawal dari kecintaan terhadap keanekaragaman rempah dan tradisi memasak Asia Tenggara, GIOI dirancang untuk membawa hidangan rumahan menjadi pengalaman bersantap kelas dunia.\n\nHingga kini, GIOI Group telah berkembang pesat membawahi koleksi merek kuliner ternama seperti GIOI Bistro & Cafe, GIOI Cafe, GIOI Ocean Gourmet, The Brassey, Shabu Baru, dan Sinar Mandala (Est. 1980).",
                'vision' => 'Menu kami memadukan tradisi dan inovasi, menawarkan perjalanan unik melintasi lanskap kuliner Asia yang beragam di mana setiap suapan menceritakan kisahnya masing-masing.',
                'mission' => 'Merancang ruang bersantap berkonsep hangat, ramah, dan estetik—mulai dari kafe produktif hingga dining tepi pantai dengan pelayanan berstandar internasional.',
                'phone' => '+62 21 5088 6100',
                'address' => 'Jl. Senopati Raya No. 88, Kebayoran Baru, Jakarta Selatan',
                'image' => 'https://images.unsplash.com/photo-1578474846511-04ba529f0b88?auto=format&fit=crop&w=1000&q=80',
                'is_active' => true,
            ]
        );
    }
}
