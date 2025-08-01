@extends('admin.layouts.admin',['title'=>'Blog'])


@section('content')
    <?php  $routeName='admin.blog' ?><br>
    <div class="card">
        <div class="card-body">
            <form action="{{ isset($model) ? route($routeName.'.update',$model->id) :  route($routeName.'.store')}}" method="POST" enctype="multipart/form-data">
                @csrf
                @isset($model)
                    @method('PUT')
                @endisset


                <div class="card card-primary card-tabs">
                    <div class="card-header p-0 pt-1">
                        <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                            @foreach(config('app.languages') as $lang)
                                <li class="nav-item ">
                                    <a
                                        class="nav-link {{$loop->first ? 'active show' : ''}}@error("$lang.title") text-danger @enderror"
                                        id="custom-tabs-one-home-tab" data-toggle="pill" href="#tab-{{$lang}}"
                                        role="tab" aria-controls="custom-tabs-one-home"
                                        aria-selected="true">{{$lang}}</a>
                                </li>

                            @endforeach

                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="custom-tabs-one-tabContent">
                            @foreach(config('app.languages') as $lang)
                                <div class="tab-pane fade {{$loop->first ? 'active show' : ''}}" id="tab-{{$lang}}"
                                     role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <div class="form-group">
                                        <label>blog_title</label>
                                        <input type="text" placeholder="Title" name="{{$lang}}[blog_title]"
                                               value="{{old($lang.'blog_title', isset($model) ? $model->translateOrDefault($lang)->blog_title : '' )}}"
                                               class="form-control">
                                        @error("$lang.blog_title")
                                        <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label>blog_text</label>
                                        <input type="text" placeholder="blog_text" name="{{$lang}}[blog_text]"
                                               value="{{old($lang.'blog_text', isset($model) ? $model->translateOrDefault($lang)->blog_text : ''  )}}"
                                               class="form-control">
                                        @error("$lang.blog_text")
                                        <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>

                                </div>
                            @endforeach

                        </div>
                    </div>

                </div>

                <div class="form-group">
                    <label>blog_date</label>
                    <input type="date" placeholder="blog_date" name="blog_date" value="{{old('blog_date',$model->blog_date ?? '')}}" class="form-control">
                    @error('blog_date')
                    <span class="text-danger">{{$message}}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>blog_img</label>
                    @isset($model)
                        <br>
                        <img width="200" src="{{asset('storage/'.$model->blog_img)}}">
                    @endisset
                    <input type="file" name="blog_img" class="form-control">
                    @error('blog_img')
                    <span class="text-danger">{{$message}}</span>
                    @enderror
                </div>
                <button class="btn btn-success">Save</button>
            </form>
        </div>
    </div>
@endsection


