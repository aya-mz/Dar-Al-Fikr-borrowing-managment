<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all(); // جلب كل المستخدمين

        foreach ($users as $user) {
            // خلينا نعطي كل مستخدم كرت واحد أو أكثر
            for ($i = 0; $i < rand(1, 3); $i++) {
                // نولّد تاريخ بداية عشوائي بين 2018 و 2025
                $year = rand(2018, 2025);
                $month = rand(1, 12);
                $day = rand(1, 28); // لتجنب مشاكل الأشهر القصيرة

                $start_date = \Carbon\Carbon::create($year, $month, $day);
                $end_date = $start_date->copy()->addYear(); // الفرق سنة بالضبط

                if($end_date->format('Y-m-d')>date('Y-m-d')){
                    $status='active';
                }else $status='unactive';
                DB::table('cards')->insert([
                    'user_id'    => $user->id,
                    'start_date' => $start_date->format('Y-m-d'),
                    'end_date'   => $end_date->format('Y-m-d'),
                    'status'     => $status,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}


