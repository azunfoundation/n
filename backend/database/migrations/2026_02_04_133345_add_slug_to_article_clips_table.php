<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSlugToArticleClipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('article_clips', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
            $table->text('description')->nullable(); // For SEO Description
            $table->unsignedBigInteger('views')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('article_clips', function (Blueprint $table) {
            $table->dropColumn(['slug', 'description', 'views']);
        });
    }
}
