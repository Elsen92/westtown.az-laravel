@extends('admin.layouts.admin',['title'=>'Monthfilter'])


@section('content')
    <?php  $routeName='admin.monthfilter' ?><br>
    <h1>aylar</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ isset($model) ? route($routeName.'.update',$model->id) :  route($routeName.'.store')}}" method="POST" enctype="multipart/form-data">
                @csrf
                @isset($model)
                    @method('PUT')
                @endisset

   <div class="form-group col-4">
                        <label>Company_id</label>
                        <select name="company_id" class="form-control">
                            @foreach($companies as $company)
                                <option value="{{$company->id}}"
                                    @selected(old('company_id',(isset($model) ? $model->company_id : null))==$company->id)
                                >{{$company->title}}</option>
                            @endforeach

                        </select>
                        @error('company_id')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>
                <div class="form-group">
                    <label>month_date</label>
                    <input type="date" placeholder="button_url" name="month_date" value="{{old('month_date',$model->month_date ?? '')}}" class="form-control">
                    @error('month_date')
                    <span class="text-danger">{{$message}}</span>
                    @enderror
                </div>


                    <div class="form-group col-3">
                        <label>Image</label>
                        <input type="file"  name="month_img" class="form-control">
                        <!--@error('$model->month_img')-->
                        <!--<span class="text-danger">{{$message}}</span>-->
                        <!--@enderror-->
                        
                         @error('month_img')
                    <span class="text-danger">{{$message}}</span>
                    @enderror
                    </div>

                <!--<div class="form-group">-->
                <!--    <label>month_img222</label>-->
                <!--    @isset($model->month_img)-->
                <!--        <br>-->
                <!--        <img width="200" src="{{asset('storage/'.$model->month_img)}}">-->
                <!--    @endisset-->
                <!--    <input type="file" name="month_img" class="form-control">-->
                <!--    @error('month_img')-->
                <!--    <span class="text-danger">{{$message}}</span>-->
                <!--    @enderror-->
                <!--</div>-->

                <button class="btn btn-success">Save</button>
            </form>
        </div>
    </div>
@endsection


