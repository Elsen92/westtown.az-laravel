<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MonthFilterImageRequest;
use App\Models\MonthFilter;
use App\Models\MonthFilterImage;
// use App\Models\Project;
use App\Services\RepositoryService\MonthFilterImageService;
use App\Services\RepositoryService\MonthfilterService;
// use App\Services\RepositoryService\ProjectService;
use Faker\Core\Number;

class MonthFilterImageController extends Controller
{
    public function __construct(protected MonthFilterImageService $monthFilterImageService)
    {

    }

    public function index()
    {
        $models=$this->monthFilterImageService->dataAllWithPaginate();
        // dd($models->toArray());
        return view('admin.month-filter-image.index',['models'=>$models]);
    }
    public function create(MonthfilterService $monthfilterService)
    {
        $monthfilter=$monthfilterService->CachedMenus();
        return view('admin.month-filter-image.form',compact('monthfilter'));
    }
    public function store(MonthFilterImageRequest $request)
    {
        $this->monthFilterImageService->store($request);
        return redirect()->route('admin.month-filter-image.index');
    }
    public function edit(MonthFilterImage $monthFilterImage,MonthfilterService $monthfilterService)
    {
        $projects=$monthfilterService->CachedMenus();
        return view('admin.month-filter-image.form',['model'=>$monthFilterImage,'monthfilter'=>$projects]);
    }
    public function update(MonthFilterImageRequest $monthFilterImageRequest,MonthFilterImage $monthFilterImage)
    {
        $this->monthFilterImageService->update($monthFilterImageRequest,$monthFilterImage);
        return redirect()->back();
    }
    public function destroy(MonthFilterImage $house)
    {
        $this->monthFilterImageService->delete($house);
        return redirect()->back();
    }
    public function status($id)
    {
        $model = MonthFilterImage::find($id);

        $model->active = request()->active;
        $model->save();

        return response()->json(['success'=>'Status change successfully.']);
    }


}
