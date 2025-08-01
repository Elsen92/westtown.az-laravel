<?php

use App\Http\Controllers\Admin\FormController;
use App\Http\Controllers\Front\AllnewsController;
use App\Http\Controllers\Front\CardController;
use App\Models\Menu;
use App\Models\News;
use App\Models\Scroll;
use App\Models\Slider;
use Illuminate\Support\Facades\Route;


Route::redirect('/',app()->getLocale());
Route::prefix('{locale}')->middleware('lang')->group(function(){
    Route::get('/project/{id}',[CardController::class,'index'])->name('card-index');
    Route::get('/item-detail/{id}',[CardController::class,'cardDetail'])->name('detail');
    
    
    Route::get('/news/{new:id}', [AllnewsController::class, 'show'])->name('show');
    
    Route::post('/veri/kaydet', [FormController::class,'send'])->name('veri.kaydet');
    
    Route::get('/', function (){
        $news=News::All();
        $head=Menu::All();
        $sliders=Slider::All();
        $scroll=Scroll::All();
    //    $contact=Contact::All();
        return view('front.index',compact('news', 'head','sliders','scroll'));
    });
    Route::get('/home',[\App\Http\Controllers\Front\HomeController::class,'home'])->name('show.home');
    
    Route::get('/news',  function (){
        return view('front.news-description');
    });
    
    
    Route::get('/cardetail',  function (){
        return view('front.carddetail2');
    });
    Route::get('/object',  function (){
        return view('front.object-card');
    });
    
    Route::get('/allnews', [AllnewsController::class, 'index'])->name('allnews');
    Route::get('/allnews/news/{new:id}', [AllnewsController::class, 'show'])->name('show');
    Route::get('/allnews/blog/{blog:id}', [AllnewsController::class, 'show2'])->name('show2');
    
    Route::get('/lang/{lang}', function ($lang) {
        \Illuminate\Support\Facades\Session::put('lang',$lang);
    //    app()->setLocale($lang);
        return redirect()->back();
    })->name('language-url');
});
require __DIR__ . '/admin-route.php';