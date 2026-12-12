<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Post::factory(50)->create();
        //jeśli w factory jest 'user_id' => User::factory() to można wygenerować użytkowników tak (dodając use App\Models\User;):
        $users = User::all();
        Post::factory(20)->recycle($users)->create();
    }
}
