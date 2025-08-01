@extends('admin.layouts.admin',['title'=>'Aylara gore filter'])
@section('content')

    <?php  $routeName='admin.monthfilter' ?>
    <h1>aylar</h1>
    <a class="btn btn-primary my-1" href="{{route($routeName.'.create')}}">Add</a>
    <br>
    <div class="card ">
        <div class="card-body">
            <table class="table table-bordered" style="text-align: center">
                <thead>
                <tr>
                    <th style="width: 10px">#</th>
                    <th style="width: 10px">company_id</th>
                   <th style="width: 10px">Projects</th>
                    <th>month_date</th>
                    <th>month_img</th>
                    <th style="width: 50px">Edit</th>
                    <th style="width: 50px">Delete</th>
                </tr>
                </thead>
                <tbody>
                @foreach($models  as $model)
                    <tr>
                        <td>{{$model->id}}</td>
                           <td>{{$model->company_id}}</td>
                          <td>{{$model->company->name}}</td>
                        <td>{{ translated_date('d/M/Y',$model->month_date)  }}</td>
                      
                        <td><img width="100" src="{{asset('storage/'.$model->month_img)}}" alt=""></td>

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
