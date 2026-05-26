<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Data diri Anda
        DB::table('mahasiswas')->insert([
            'nim' => '2024001',
            'nama' => 'Ken Izmie Mumtazzacky',
            'jenis_kelamin' => 'L',
            'alamat' => 'Surabaya',
            'tanggal_lahir' => '2006-03-29',
            'program_studi' => 'Teknik Informatika',
            'angkatan' => '2024',
            'email' => 'kenzacky1@example.com',
            'status' => 'Aktif',
            'agama' => 'Islam',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // 20 data dummy dengan Faker
        for ($i = 0; $i < 20; $i++) {
            $jenis_kelamin = $faker->randomElement(['L', 'P']);
            
            DB::table('mahasiswas')->insert([
                'nim' => $faker->unique()->numerify('2024####'),
                'nama' => $faker->name($jenis_kelamin == 'L' ? 'male' : 'female'),
                'jenis_kelamin' => $jenis_kelamin,
                'alamat' => $faker->address(),
                'tanggal_lahir' => $faker->date('Y-m-d', '2005-12-31'),
                'program_studi' => $faker->randomElement([
                    'Teknik Informatika',
                    'Sistem Informasi',
                    'Teknik Komputer',
                    'Manajemen Informatika',
                    'Ilmu Komputer'
                ]),
                'angkatan' => $faker->numberBetween(2022, 2025),
                'email' => $faker->unique()->email(),
                'status' => $faker->randomElement(['Aktif', 'Cuti', 'Lulus', 'Drop Out']),
                'agama' => $faker->randomElement([
                    'Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'
                ]),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}