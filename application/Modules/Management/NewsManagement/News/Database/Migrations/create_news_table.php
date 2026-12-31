<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/NewsManagement/News/Database/create_news_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning website
            $table->string('title', 250)->nullable();
            $table->string('kicker', 150)->nullable();
            $table->unsignedBigInteger('news_category_id')->nullable();
            $table->unsignedBigInteger('reporter_id')->nullable();
            $table->enum('news_status', ['draft', 'review', 'published'])->nullable()->default('draft');
            $table->dateTime('published_at')->nullable();
            $table->string('location', 150)->nullable();
            $table->string('source', 150)->nullable();
            $table->string('cover_image', 255)->nullable();
            $table->string('image_caption', 250)->nullable();
            $table->text('gallery')->nullable();
            $table->string('video_link', 255)->nullable();
            $table->enum('is_lead', ['yes', 'no'])->nullable()->default('no');
            $table->enum('is_breaking', ['yes', 'no'])->nullable()->default('no');
            $table->enum('is_featured', ['yes', 'no'])->nullable()->default('no');
            $table->enum('allow_comments', ['yes', 'no'])->nullable()->default('yes');
            $table->string('tags', 500)->nullable();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('meta_title', 200)->nullable();
            $table->string('meta_description', 300)->nullable();
            $table->unsignedBigInteger('views')->default(0);

            $table->bigInteger('creator')->unsigned()->nullable();
            $table->string('slug', 80)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->index(['tenant_id', 'status', 'news_status', 'published_at'], 'news_website');
            $table->index(['tenant_id', 'news_category_id', 'published_at'], 'news_of_category');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
