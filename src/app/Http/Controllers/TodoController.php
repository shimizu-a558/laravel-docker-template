<?php
//TodoController
namespace App\Http\Controllers;
//4
use App\Todo;
use Illuminate\Http\Request; // 追記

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
    return view('todo.create'); // 追記11
   
// dd('新規作成画面のルート実行！');
/*'todo.create' を入れる理由は、Laravelの view() 関数が
「resources/views/ フォルダの中にある todo フォルダ内の create.blade.php」
を探しに行くというルールになっているからです。
*/
}
public function store(Request $request)
{
    //$content = $request->input('content'); // 追記13
    $inputs = $request->all(); // 変更14
//メソッドインジェクション
    /*
    dd($content); // 追記13
    dd($inputs); // 追記14
    
    $content  = $request->input('content');
    $title    = $request->input('title');
    $location = $request->input('location');
    $deadline = $request->input('deadline');
    $category = $request->input('category');

*/
    // 1. todosテーブルの1レコードを表すTodoクラスをインスタンス化
    $todo = new Todo(); 
    //$todo->user_id = Auth::id(); // ログインしている攻撃者のユーザID：2を代入
    // 2. Todoインスタンスのカラム名のプロパティに保存したい値を代入
    //$todo->content = $content;14
    //$todo->content = $inputs['content']; // 変更14
    $todo->fill($inputs); // 変更
    /*
    $todo->title    = $title;
    $todo->location = $location;
    $todo->deadline = $deadline;
    $todo->category = $category;
    $todo->save();
    */
    // 3. Todoインスタンスの`->save()`を実行してオブジェクトの状態をDBに保存するINSERT文を実行
    $todo->save();
    return redirect()->route('todo.index'); // 追記
}

}


