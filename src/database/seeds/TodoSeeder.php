<?php

use Illuminate\Database\Seeder;

class TodoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */


public function run()
{
     DB::table('todos')->truncate();
     //1　メソッドの引数のテーブルを操作するための準備
     //1　truncateメソッドは該当のテーブルのレコードをすべて削除するTRUNCATE文を実行します。
    $testData = [
        [
            'content' => 'PHP Appセクションを終える',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'content' => 'Laravel Lessonを終える',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ];
    DB::table('todos')->insert($testData); 
    //1　テストデータをtodosテーブルに投入する処理を実装
}
}
