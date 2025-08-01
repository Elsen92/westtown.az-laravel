@extends('admin.layouts.admin',['title'=>'News'])
@section('content')

    <?php  $routeName='admin.news' ?>
    <a class="btn btn-primary my-1" href="{{route('admin.news.create')}}">Add</a>
    <br>
    <div class="card ">
        <div class="card-body">
            <table class="table table-bordered" style="text-align: center">
                <thead>
                <tr>
                    <th style="width: 10px">#</th>
                    <th>news_title</th>
                    <th>news_text</th>
                    <th>news_source</th>
                    <th>news_date</th>
                    <th>news_img</th>

                    <th style="width: 50px">Edit</th>
                    <th style="width: 50px">Delete</th>
                </tr>
                </thead>
                <tbody>
                @foreach($models  as $model)
                    <tr>
                        <td>{{$model->id}}</td>
                        <td>{{$model->news_title}}</td>
                        <td>{{$model->news_text}}</td>
                        <td>{{$model->news_source}}</td>
                        <td>{{$model->news_date}}</td>
                        <td><img width="100" src="{{asset('storage/'.$model->news_img)}}" alt=""></td>

                        <td>
                            <a href="{{route($routeName.'.edit',$model->id)}}" class="btn btn-warning">Edit</a>
                        </td>
                        <td>
                            <form class="delete-form" action="{{ route($routeName.'.destroy',$model->id) }}" method="POST">
                                @method('DELETE')
                                @csrf
                                <button class="btn btn-danger">Delete</button>
                            </form>
                        </td>

                    </tr>
                @endforeach
                </tbody>
            </table>
            <br>
            {{$models->links('pagination::bootstrap-4')}}
        </div>
    </div>
@endsection
