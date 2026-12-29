<?php
//TodoController
namespace App\Http\Controllers;
//4
use App\Todo;

//use Illuminate\Http\Request;

class TodoController extends Controller
{
     // <ここから2>
    public function index()
    {
        //dd('Hello World!');追記2
        
        // 追加4
        $todo = new Todo();
        //todosテーブルのレコードを全件取得するための実装4
         $todos = $todo->all();
         //dd()デバック単語
         //dd($todos);

        //return view('todo.index'); // 3
        return view('todo.index', ['todos' => $todos]);
    }
    // <ここまで2>


//追記11
public function create()
{
      // TODO: 第1引数を指定
    return view('todo.create'); // 追記
   
// dd('新規作成画面のルート実行！');
}

}


