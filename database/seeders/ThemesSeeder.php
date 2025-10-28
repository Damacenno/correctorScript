<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Theme;

class ThemesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Theme::create([
            'theme_name' => 'Desafios para a valorização da herança africana no Brasil',
            'theme_redactions_made' => 0
        ]);

        Theme::create([
            'theme_name' => 'Desafios para o enfrentamento da invisibilidade do trabalho de cuidado realizado pela mulher no Brasil',
            'theme_redactions_made' => 0
        ]);

        Theme::create([
            'theme_name' => ' Invisibilidade e registro civil: garantia de acesso à cidadania no Brasil',
            'theme_redactions_made' => 0
        ]);
    }
}
