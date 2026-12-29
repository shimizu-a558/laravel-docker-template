<!-- ここからtodo index.blade-->

      @extends('layouts.base') <!-- 追記 -->
       @section('content') <!-- 追記 -->
        <div class="row justify-content-center">
          <div class="col-md-8">
            <!-- ここから 10-->
              <!-- href属性にURL追記,修正 -->
              <!--route('ルート名')とすることで、ルート名からそのルートで設定したURLを生成することができます。
                  つまり、route('トゥドゥ、クリエイト') を実行した時の返り値は 住所//ローカル数字/トゥドゥ/クリエイト という
                  文字列になるということ-->
               <!--{{--<a class="btn btn-success" href="{{ route('todo.create') }}">ToDoを追加</a>--}}-->
               <a class="btn btn-success" href="{{ url('/todo/create') }}">ToDoを追加</a>
               </p>
            <!-- ここまで 10-->
            <div class="card">
              <div class="card-header">
                ToDo一覧
              </div>
              <div class="list-group list-group-flush">
                @foreach ($todos as $todo)
                  <div class="d-flex align-items-center p-2">
                    <span class="col-9">{{ $todo->content }}</span>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
        @endsection

