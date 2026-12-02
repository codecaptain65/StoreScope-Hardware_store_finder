<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            'Nairobi'  => ['Westlands', 'Karen', 'Kasarani', 'Langata', 'Embakasi'],
            'Kiambu'   => ['Ruiru', 'Thika', 'Kiambu Town', 'Limuru', 'Kikuyu'],
            'Mombasa'  => ['Nyali', 'Kisauni', 'Likoni', 'Changamwe'],
            'Nakuru'   => ['Nakuru Town', 'Naivasha', 'Gilgil', 'Molo', 'Njoro','Rongai', 'Subukia', 'Bahati', 'Olenguruone', 'Salgaa', 'Elementaita',],
            'Kisumu'   => ['Kisumu CBD', 'Kondele', 'Mamboleo'],

            'Kilifi'    => [
                'Kilifi Town', 'Malindi', 'Watamu', 'Mtwapa',
                'Mariakani', 'Vipingo', 'Kaloleni', 'Ganze', 'Bamba',
            ],
            'Meru'      => [
                'Meru Town', 'Maua', 'Nkubu', 'Timau',
                'Mitunguu', 'Mikinduri', 'Githongo', 'Kariene', 'Muthara',
            ],
            'Isiolo'    => [
                'Isiolo Town', 'Merti', 'Garbatulla', 'Oldonyiro', 'Kipsing',
            ],
            'Embu'      => [
                'Embu Town', 'Runyenjes', 'Siakago', 'Ishiara',
                'Mwea', 'Kiritiri', 'Kyeni', 'Nthawa',
            ],
            "Murang'a"  => [
                "Murang'a Town", 'Maragua', 'Kangema', 'Mathioya',
                'Kigumo', 'Kandara', 'Gatanga', 'Makuyu', 'Kenol',
            ],
        ];


        foreach ($locations as $countyName => $towns) {
            $county = DB::table('counties')
                ->where('name', $countyName)
                ->first();

            if ($county) {
                $countyId = $county->id;
            } else {
                $countyId = DB::table('counties')->insertGetId([
                    'name'       => $countyName,
                    'slug'       => Str::slug($countyName),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach ($towns as $townName) {
                // Skip if this town already exists under this county
                $exists = DB::table('towns')
                    ->where('county_id', $countyId)
                    ->where('name', $townName)
                    ->exists();

                if (!$exists) {
                    DB::table('towns')->insert([
                        'county_id'  => $countyId,
                        'name'       => $townName,
                        'slug'       => Str::slug($townName),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}