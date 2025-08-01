@extends('admin.layouts.admin',['title'=>'month-filter-image'])


@section('content')
    <?php $routeName='admin.month-filter-image'?>
    <div class="card">
        <div class="card-body">
            <form action="{{ isset($model) ? route($routeName.'.update',$model->id) :  route($routeName.'.store')}}" method="POST" enctype="multipart/form-data">
                @csrf
                @isset($model)
                    @method('PUT')
                @endisset


                <div class="row">
                    <div class="form-group col-4">
                                            <label for="item">Month</label>
                                            <select id="item" class="form-control" name="monthfilter_id">
                                                @foreach($monthfilter as $filter)
                                                    <option value="{{$filter->id}}"
                                                        @selected(old('monthfilter_id',(isset($model) ? $model->monthfilter_id : null))==$filter->id)
                                                    >{{$filter->month_date}}</option>
                                                @endforeach
                                            </select>
                                            @error('monthfilter_id')
                                            <span class="text-danger">{{$message}}</span>
                                            @enderror
                                        </div>

                   
       
                    <div class="form-group col-2 d-flex flex-column">
                        <label>Active</label>
                        <input type="checkbox" name="active" value="1" @checked(old('active',$model->active ?? ''))
                        style="width: 20px;height: 20px"
                        >
                        @error('active')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>


                    @isset($model->image)
                        <div class="form-group col-3">
                            <img src="{{asset('storage/'.$model->image)}}" width="100px" height="50px">
                        </div>
                    @endisset
                    <div class="form-group col-3">
                        <label>Image</label>
                        <input type="file"  name="image" class="form-control">
                        @error('image')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                  

                </div>

                <button class="btn btn-success">Save</button>
            </form>
        </div>
    </div>
@endsection


