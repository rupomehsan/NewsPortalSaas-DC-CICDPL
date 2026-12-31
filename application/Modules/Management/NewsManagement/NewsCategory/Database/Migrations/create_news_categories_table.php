<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/NewsManagement/NewsCategory/Database/create_news_categories_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('news_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning website
            $table->string('name', 100)->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('color', 20)->nullable();
            $table->enum('show_in_menu', ['yes', 'no'])->nullable()->default('yes');
            $table->enum('show_on_home', ['yes', 'no'])->nullable()->default('yes');
            $table->integer('display_order')->nullable();
            $table->string('image', 255)->nullable();
            $table->text('description')->nullable();

            $table->bigInteger('creator')->unsigned()->nullable();
            $table->string('slug', 80)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_categories');
    }
};
