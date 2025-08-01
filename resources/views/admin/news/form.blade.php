@extends('admin.layouts.admin',['title'=>'Slider'])


@section('content')
    <?php  $routeName='admin.news' ?><br>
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
                                        <label>Title</label>
                                        <input type="text" placeholder="Title" name="{{$lang}}[news_title]"
                                               value="{{old($lang.'news_title', isset($model) ? $model->translateOrDefault($lang)->news_title : '' )}}"
                                               class="form-control">
                                        @error("$lang.news_title")
                                        <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label>news Text</label>
                                        <input type="text" placeholder="text" name="{{$lang}}[news_text]"
                                               value="{{old($lang.'news_text', isset($model) ? $model->translateOrDefault($lang)->news_text : ''  )}}"
                                               class="form-control">
                                        @error("$lang.news_text")
                                        <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>news_source</label>
                                        <input type="text" placeholder="button_text" name="{{$lang}}[news_source]"
                                               value="{{old($lang.'news_source', isset($model) ? $model->translateOrDefault($lang)->news_source : ''  )}}"
                                               class="form-control">
                                        @error("{{$lang}}[news_source]")
                                        <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>

                </div>

                <div class="form-group">
                    <label>news_date</label>
                    <input type="text" placeholder="button_url" name="news_date" value="{{old('news_date',$model->news_date ?? '')}}" class="form-control">
                    @error('news_date')
                    <span class="text-danger">{{$message}}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>news_img</label>
                    @isset($model)
                        <br>
                        <img width="200" src="{{asset('storage/'.$model->news_img)}}">
                    @endisset
                    <input type="file" name="news_img" class="form-control">
                    @error('news_img')
                    <span class="text-danger">{{$message}}</span>
                    @enderror
                </div>

                <button class="btn btn-success">Save</button>
            </form>
        </div>
    </div>
@endsection


