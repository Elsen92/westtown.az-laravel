<?php

namespace App\Services\RepositoryService;

use App\Models\MonthFilterImage;
use App\Repositories\MonthFilterImageRepository;
use App\Models\Company;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Cache;
use function GuzzleHttp\Promise\queue;

class MonthFilterImageService
{
  public function __construct(protected MonthFilterImageRepository $repository,
                                protected FileUploadService $fileUploadService)
    {
    }
    public function dataAllWithPaginate()
    {
        return $this->repository->paginate(5);
    }

    public function store($request)
    {
        $data=$request->all();

        $data['image']=$this->fileUploadService
            ->uploadFile($request->image,'monthfilterimages');
       
        $data['active']=$data['active'] ?? false;


        $model= $this->repository->save($data,new MonthFilterImage());

        self::ClearCached();
        return $model;
    }
    public function update($request,$model)
    {
        $data=$request->all();

        if($request->has('image')){
            $data['image']=$this->fileUploadService
                ->replaceFile($request->image,$model->image,'monthfilterimages');
        }
       
        $data['active']=$data['active'] ?? false;

        $model=$this->repository->save($data,$model);
        self::ClearCached();
        return $model;
    }

    public function delete($model)
    {
        self::ClearCached();
        $this->fileUploadService->removeFile($model->image);
        return $this->repository->delete($model);
    }

    public function CachedMonthFilterImages()
    {
        return Cache::rememberForever('monthfilterimages',
            function (){
                return $this->repository->all();
            });
    }

    public static function ClearCached()
    {
        Cache::forget('monthfilterimages');
    }
}
