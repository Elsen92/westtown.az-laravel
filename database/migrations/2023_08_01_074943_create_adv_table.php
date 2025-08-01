<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('advs', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('set null');

        });
        Schema::create('adv_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('adv_id');
            $table->string('locale')->index();
            $table->string('name')->nullable();
            $table->string('title')->nullable();

            $table->unique(['adv_id', 'locale']);
            $table->foreign('adv_id')->references('id')->on('advs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_translations');
        Schema::dropIfExists('projects');
    }
};
