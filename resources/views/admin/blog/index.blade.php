@extends('admin.layouts.admin',['title'=>'Blog'])
@section('content')

    <?php  $routeName='admin.blog' ?>
    <a class="btn btn-primary my-1" href="{{route('admin.blog.create')}}">Add</a>
    <br>
    <div class="card ">
        <div class="card-body">
            <table class="table table-bordered" style="text-align: center">
                <thead>
                <tr>
                    <th style="width: 10px">#</th>
                    <th>blog_title</th>
                    <th>blog_text</th>
                    <th>blog_date</th>
                    <th>blog_img</th>

                    <th style="width: 50px">Edit</th>
                    <th style="width: 50px">Delete</th>
                </tr>
                </thead>
                <tbody>
                @foreach($models  as $model)
                    <tr>
                        <td>{{$model->id}}</td>
                        <td>{{$model->blog_title}}</td>
                        <td>{{$model->blog_text}}</td>
                        <td><p>{{ translated_date('d F Y', $model->blog_date, app()->getLocale()) }}</p></td>
                        <td><img width="100" src="{{asset('storage/'.$model->blog_img)}}" alt=""></td>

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
