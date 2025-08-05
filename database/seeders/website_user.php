<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\websiteusers;

class website_user extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        websiteusers::create([
            'Name' => 'Daniyal',
            'Email' => 'daniyal@gmail.com',
            'Date of Birth' => '22 - 2 - 2006',
            'Contact' => '0323 - 3467398',
            'Password' => 'Daniyal_Password',
            'gender' => 'Male',
            'City' => 'Karachi',
            'State' => 'Pakistan',
            'Profile' => 'this is my profile',
        ]);
    }
}
