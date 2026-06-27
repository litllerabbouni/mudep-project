<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            'Abidjan',
            'Agnéby-Tiassa',
            'Bafing',
            'Bagoué',
            'Bélier',
            'Béré',
            'Bounkani',
            'Cavally',
            'Folon',
            'Gbêkê',
            'Gbôklè',
            'Gôh',
            'Gontougo',
            'Grands-Ponts',
            'Guémon',
            'Hambol',
            'Haut-Sassandra',
            'Iffou',
            'Indénié-Djuablin',
            'Kabadougou',
            'La Mé',
            'Lôh-Djiboua',
            'Marahoué',
            'Moronou',
            'Nawa',
            "N'Zi",
            'Poro',
            'San-Pedro',
            'Sud-Comoé',
            'Tchologo',
            'Tonkpi',
            'Yamoussoukro',
            'Worodougou',
        ];

        foreach ($regions as $name) {
            Region::updateOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name)]
            );
        }
    }
}
