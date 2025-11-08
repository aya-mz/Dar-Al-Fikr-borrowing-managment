<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FavoritesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userIds=User::pluck('id');
        foreach($userIds as $userId){
            $bookIds=DB::table('books')->pluck('id')->shuffle()->take(10);
            foreach($bookIds as $bookId){
                DB::table('favorites')->insert([
                    'user_id'=>$userId,
                    'book_id'=>$bookId
                ]);
            }
        }    }
}
