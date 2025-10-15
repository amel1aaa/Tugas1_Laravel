<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class author extends Model
{
    private $author = [
        [
            'id' => 1,
            'name' => 'Andrea Hirata',
            'photo' => 'andrea.jpg',
            'bio' => 'Penulis terkenal asal Indonesia yang dikenal melalui novel "Laskar Pelangi".',
        ],
        [
            'id' => 2,
            'name' => 'Tere Liye',
            'photo' => 'tere_liye.jpg',
            'bio' => 'Penulis populer Indonesia dengan banyak karya bertema kehidupan dan moral.',
        ],
        [
            'id' => 3,
            'name' => 'Dewi Lestari',
            'photo' => 'dee_lestari.jpg',
            'bio' => 'Penulis dan musisi Indonesia, dikenal lewat novel "Supernova".',
        ],
        [
            'id' => 4,
            'name' => 'Ahmad Fuadi',
            'photo' => 'ahmad_fuadi.jpg',
            'bio' => 'Penulis novel trilogi "Negeri 5 Menara" yang terinspirasi dari pengalaman pribadinya.',
        ],
        [
            'id' => 5,
            'name' => 'Habiburrahman El Shirazy',
            'photo' => 'habiburrahman.jpg',
            'bio' => 'Penulis novel religi terkenal seperti "Ayat-Ayat Cinta" dan "Ketika Cinta Bertasbih".',
        ],
    ];
}
