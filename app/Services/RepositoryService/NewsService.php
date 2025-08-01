<?php

namespace App\Services\RepositoryService;

use App\Http\Requests\NewsRequest;
use App\Models\News;
use App\Repositories\NewsRepository;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Cache;

class NewsService
{
    public function __construct(protected NewsRepository $repository,
                                protected FileUploadService $fileUploadService)
    {
    }
    public function dataAllWithPaginate()
    {
        return $this->repository->paginate(5,['translations']);
    }

    public function store(NewsRequest $newsrequest)
    {
        $data=$newsrequest->all();
        $data['news_img'] = $this->fileUploadService->uploadFile($newsrequest->news_img, 'news');

        $model= $this->repository->save($data,new News());

        self::ClearCached();
        return $model;
    }
    public function update($request,$model)
    {
        $data=$request->all();
        if ($request->has('news_img')) {
            $data['news_img'] = $this->fileUploadService->replaceFile($request->news_img, $model->news_img, 'news');
        }
        $model=$this->repository->save($data,$model);
        self::ClearCached();
        return $model;
    }

    public function delete($model)
    {
        self::ClearCached();
        return $this->repository->delete($model);
    }

    public function CachedMenus()
    {
        return Cache::rememberForever('news',
            function (){
                return $this->repository->all(with:['translations']);
            });
    }

    public static function ClearCached()
    {
        Cache::forget('news');
    }
}
