<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{


    public function up(): void
    {
        Schema::create('slider', function (Blueprint $table) {
            $table->id();
            $table->string('button_url');
            $table->string('slider_img');
            $table->timestamps();
        });


        Schema::create('slider_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('slider_id');
            $table->text('title');
            $table->string('text')->nullable();
            $table->string('button_text');

            $table->string('locale')->index();
            $table->unique(['slider_id', 'locale']);
            $table->foreign('slider_id')->references('id')->on('slider')->onDelete('cascade');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('slider_translations');
        Schema::dropIfExists('slider');
    }
};
