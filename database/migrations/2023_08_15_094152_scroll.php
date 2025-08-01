<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('scroll', function (Blueprint $table) {
            $table->id();
            $table->string('slider_img');
            $table->timestamps();
        });


        Schema::create('scroll_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('scroll_id');
            $table->text('title');
            $table->string('text')->nullable();

            $table->string('locale')->index();
            $table->unique(['scroll_id', 'locale']);
            $table->foreign('scroll_id')->references('id')->on('scroll')->onDelete('cascade');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('scroll_translations');
        Schema::dropIfExists('scroll');
    }
};
