<?php

namespace App\Models;

use App\Models\Genres;
use Illuminate\Database\Eloquent\Model;

class Genres extends Model
{
    private $genres = [ 
        [
            'id' => 1,
            'name' => 'Drama',
            'description' => 'Genre yang berfokus pada konflik emosional dan kehidupan sehari-hari tokoh-tokohnya.'
        ],
        ['id' => 2,
        'name' => 'Romance',
        'description' => 'Genre yang menggambarkan kisah cinta dan hubungan antara dua atau lebih karakter.'
        ],
        ['id' => 3,
        'name' => 'Science Fiction',
        'description' => 'Genre yang menggabungkan sains, teknologi, dan imajinasi masa depan.'
        ],
        ['id' => 4,
        'name' => 'Thriller',
        'description' => 'Genre yang menegangkan dengan alur cepat, misteri, dan kejutan yang tidak terduga.'
        ],
        ['id' => 5,
        'name' => 'Poetry',
        'description' => 'Karya sastra dalam bentuk puisi yang mengekspresikan perasaan dan pemikiran penulisnya.'
        ],
    ];

    public function getGenres(){
        return $this->genres;
    }
}
