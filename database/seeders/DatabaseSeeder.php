<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users — created only by admin in production
        $admin = User::create([
            'first_name' => 'Super',
            'last_name'  => 'Admin',
            'email'      => 'admin@skilzz.com',
            'password'   => Hash::make('password'),
            'role'       => 'admin',
        ]);

        $tester = User::create([
            'first_name' => 'Test',
            'last_name'  => 'Tester',
            'email'      => 'tester@skilzz.com',
            'password'   => Hash::make('password'),
            'role'       => 'tester',
        ]);

        User::create([
            'first_name' => 'John',
            'last_name'  => 'Customer',
            'email'      => 'customer@skilzz.com',
            'password'   => Hash::make('password'),
            'role'       => 'customer',
        ]);

        // Categories
        $php = Category::create(['name' => 'PHP', 'description' => 'PHP programiranje']);
        $js  = Category::create(['name' => 'JavaScript', 'description' => 'JS i frontend']);
        Category::create(['name' => 'Baze podataka', 'description' => 'SQL, NoSQL, ORMs']);

        // Quiz 1 — PHP osnove (pass: 2 poena)
        $quiz1 = Quiz::create([
            'created_by'  => $tester->id,
            'category_id' => $php->id,
            'title'       => 'PHP Osnove',
            'description' => 'Testiranje osnovnog znanja PHP-a.',
            'is_active'   => true,
            'time_limit'  => 15,
            'pass_score'  => 2,
        ]);

        $q1 = Question::create([
            'quiz_id'       => $quiz1->id,
            'question_text' => 'Šta je PHP?',
            'type'          => 'single',
            'points'        => 1,
            'order'         => 1,
        ]);

        Answer::insert([
            ['question_id' => $q1->id, 'answer_text' => 'Programski jezik za backend', 'is_correct' => true,  'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q1->id, 'answer_text' => 'Frontend framework',          'is_correct' => false, 'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q1->id, 'answer_text' => 'Baza podataka',               'is_correct' => false, 'order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q1->id, 'answer_text' => 'Operativni sistem',           'is_correct' => false, 'order' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $q2 = Question::create([
            'quiz_id'       => $quiz1->id,
            'question_text' => 'Koji su tačni PHP tipovi podataka?',
            'type'          => 'multiple',
            'points'        => 2,
            'order'         => 2,
        ]);

        Answer::insert([
            ['question_id' => $q2->id, 'answer_text' => 'string',  'is_correct' => true,  'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q2->id, 'answer_text' => 'integer', 'is_correct' => true,  'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q2->id, 'answer_text' => 'table',   'is_correct' => false, 'order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q2->id, 'answer_text' => 'boolean', 'is_correct' => true,  'order' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Quiz 2 — JavaScript (pass: 3 poena)
        $quiz2 = Quiz::create([
            'created_by'  => $tester->id,
            'category_id' => $js->id,
            'title'       => 'JavaScript Osnove',
            'description' => 'Testiranje znanja JavaScript-a.',
            'is_active'   => true,
            'time_limit'  => 20,
            'pass_score'  => 3,
        ]);

        $q3 = Question::create([
            'quiz_id'       => $quiz2->id,
            'question_text' => 'Što je closure u JavaScript-u?',
            'type'          => 'single',
            'points'        => 2,
            'order'         => 1,
        ]);

        Answer::insert([
            ['question_id' => $q3->id, 'answer_text' => 'Funkcija koja ima pristup svom leksičkom opsegu', 'is_correct' => true,  'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q3->id, 'answer_text' => 'Nova klasa u ES6',                                 'is_correct' => false, 'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q3->id, 'answer_text' => 'HTML element',                                     'is_correct' => false, 'order' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $q4 = Question::create([
            'quiz_id'       => $quiz2->id,
            'question_text' => 'Koji su načini deklaracije varijabli u JS?',
            'type'          => 'multiple',
            'points'        => 2,
            'order'         => 2,
        ]);

        Answer::insert([
            ['question_id' => $q4->id, 'answer_text' => 'var',  'is_correct' => true,  'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q4->id, 'answer_text' => 'let',  'is_correct' => true,  'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q4->id, 'answer_text' => 'const','is_correct' => true,  'order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $q4->id, 'answer_text' => 'dim',  'is_correct' => false, 'order' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
