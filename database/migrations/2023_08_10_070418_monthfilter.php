<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('monthfilter', function (Blueprint $table) {
            $table->id();
              $table->unsignedBigInteger('company_id')->nullable();

            $table->string('live-cam');
            $table->string('month_img');
            $table->date('month_date');
            $table->timestamps();
             $table->foreign('company_id')->references('id')->on('monthfilter')->onDelete('set null');

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('monthfilter');

    }
};
