<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\mystudents;

class StudentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        mystudents::create([
            'Name' => 'Saqib',
            'Email' => 'saqib@gmail.com',
            'City' => 'Lahore'
        ]);
        mystudents::create([
            'Name' => 'Daniyal',
            'Email' => 'Daniyal@gmail.com',
            'City' => 'karachi'
        ]);
    }
}
