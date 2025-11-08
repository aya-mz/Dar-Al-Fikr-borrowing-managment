<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\verifications;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */     
    public function run(): void
    {
        User::query()->create([
            'name'=>'aya',
            'email'=>'aya.almzayek@gmail.com',
            'phone_Number'=>'0940759183',
            'password'=>12345678,
        ]);
        verifications::query()->create([
            'name'=>'aya',
            'email'=>'aya.almzayek@gmail.com',
            'phone_Number'=>'0940759183',
            'password'=>12345678,
            'code'=>'noCode'
        ]);
        User::query()->create([
            'name'=>'hadeel',
            'email'=>'hadeel154825@gmail.com',
            'phone_Number'=>'0945645646',
            'password'=>12345678,
        ]);
        verifications::query()->create([
            'name'=>'hadeel',
            'email'=>'hadeel154825@gmail.com',
            'phone_Number'=>'0945645646',
            'password'=>12345678,
            'code'=>'noCode'
        ]);
        User::query()->create([
            'name'=>'magda',
            'email'=>'magodalesh@gmail.com',
            'phone_Number'=>'0957492764',
            'password'=>12345678,
        ]);
        verifications::query()->create([
            'name'=>'magda',
            'email'=>'magodalesh@gmail.com',
            'phone_Number'=>'0957492764',
            'password'=>12345678,
            'code'=>'noCode'
        ]);
        User::query()->create([
            'name'=>'lujain',
            'email'=>'lujain6azaz@gmail.com',
            'phone_Number'=>'0934665220',
            'password'=>12345678,
        ]);
        verifications::query()->create([
            'name'=>'lujain',
            'email'=>'lujain6azaz@gmail.com',
            'phone_Number'=>'0934665220',
            'password'=>12345678,
            'code'=>'noCode'
        ]);
        User::query()->create([
            'name'=>'enas',
            'email'=>'enassoud7@gmail.com',
            'phone_Number'=>'0947582250',
            'password'=>12345678,
        ]);
        verifications::query()->create([
            'name'=>'enas',
            'email'=>'enassoud7@gmail.com',
            'phone_Number'=>'0947582250',
            'password'=>12345678,
            'code'=>'noCode'
        ]);
    }
}
