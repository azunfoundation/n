<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEpaperTables extends Migration
{
    public function up()
    {
        Schema::create('editions', function (Blueprint $table) {
            $table->id();
            $table->date('publish_date')->index();
            $table->string('name');
            $table->string('status')->default('draft'); // draft, processing, published
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('edition_id')->constrained()->cascadeOnDelete();
            $table->integer('page_number');
            $table->string('image_path')->nullable(); // High res
            $table->string('thumbnail_path')->nullable(); // Low res
            $table->integer('width')->nullable();
            $table->integer('height')->nullable();
            $table->timestamps();
            
            // Ensure unique pages per edition
            $table->unique(['edition_id', 'page_number']);
        });

        Schema::create('clips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->json('coordinates'); // x, y, width, height
            $table->string('image_path'); // The cropped image
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('public_url')->nullable();
            $table->integer('views')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('clips');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('editions');
    }
}
