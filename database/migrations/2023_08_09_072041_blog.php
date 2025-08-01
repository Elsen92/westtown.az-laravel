<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{ public function up(): void
    {
        Schema::create('blog', function (Blueprint $table) {
            $table->id();
            $table->date('blog_date');
            $table->string('blog_img');
            $table->timestamps();
        });


        Schema::create('blog_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('blog_id');
            $table->text('blog_title');
            $table->text('blog_text');

            $table->string('locale')->index();
            $table->unique(['blog_id', 'locale']);
            $table->foreign('blog_id')->references('id')->on('blog')->onDelete('cascade');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('blog_translations');
        Schema::dropIfExists('blog');
    }
};
