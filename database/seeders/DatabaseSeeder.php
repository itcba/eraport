<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\ModelDevisi;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        ModelDevisi::create([
            'name_devisi' => 'BOTOL'
        ]);

        ModelDevisi::create([
            'name_devisi' => 'MULSA'
        ]);

        ModelDevisi::create([
            'name_devisi' => 'SPRAYER'
        ]);

        ModelDevisi::create([
            'name_devisi' => 'ALL'
        ]);

        $model = new ModelDevisi();
        $data = $model->all();
        $position = 1;
        $id = "";
        foreach ($data as $d) {
            User::create([
                'name_user' => 'Kepala ' . $d->name_devisi,
                'nip' => '123' . $position,
                'email' => 'kepala' . $position,
                'password' => 'kepala' . $position,
                'devisi' => $d->id,
                'jabatan' => '1',
                'status' => '1'
            ]);
            $position++;
            if ($d->name_devisi == "ALL") $id = $d->id;
        }

        User::create([
            'name_user' => 'Administrator',
            'nip' => '123',
            'email' => 'admin',
            'password' => 'admin',
            'devisi' => $id,
            'jabatan' => '2',
            'status' => '1'
        ]);

        User::create([
            'name_user' => 'Super Admin',
            'nip' => '321',
            'email' => 'super',
            'password' => 'super',
            'devisi' => $id,
            'jabatan' => '5',
            'status' => '1'
        ]);
    }
}