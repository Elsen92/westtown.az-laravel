<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new  class extends Migration{
    public function up(): void
{
    Schema::create('news', function (Blueprint $table) {
        $table->id();
        $table->string('news_date');
        $table->string('news_img');
        $table->timestamps();
    });


    Schema::create('news_translations', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('news_id');
        $table->text('news_title');
        $table->text('news_text');
        $table->string('news_source')->nullable();

        $table->string('locale')->index();
        $table->unique(['news_id', 'locale']);
        $table->foreign('news_id')->references('id')->on('news')->onDelete('cascade');
    });
}


    public function down(): void
{
    Schema::dropIfExists('news_translations');
    Schema::dropIfExists('news');
}
};
