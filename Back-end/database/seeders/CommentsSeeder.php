<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommentsSeeder extends Seeder
{
    public function run(): void
    {
        $comments = [
            "الكتاب رائع جدًا، أنصح بقراءته!",
            "أسلوب الكاتب مميز ويشد القارئ.",
            "القصة مشوقة من البداية حتى النهاية.",
            "لم يعجبني كثيرًا، توقعت أكثر.",
            "كتاب ممتع ويستحق الوقت.",
            "الفكرة جميلة ولكن التنفيذ ضعيف.",
            "أنصح به لمحبي هذا النوع من الروايات.",
            "اللغة سهلة والسرد ممتع.",
            "أفضل كتاب قرأته هذا العام!",
            "النهاية لم تكن متوقعة أبدًا.",
        ];

        // رجع IDs فقط
        $userIds = User::pluck('id');

        foreach ($userIds as $userId) {
            $bookIds = DB::table('books')->pluck('id')->shuffle()->take(10);
            foreach ($bookIds as $bookId) {
                DB::table('comments')->insert([
                    'user_id'     => $userId,
                    'book_id'     => $bookId,
                    'comment'     => $comments[array_rand($comments)],
                    'comment_time'=> now()->subDays(rand(0, 365))->toDateTimeString(),
                ]);
            }
        }
    }
}
