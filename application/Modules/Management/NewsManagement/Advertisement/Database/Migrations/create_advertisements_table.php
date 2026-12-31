<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/NewsManagement/Advertisement/Database/create_advertisements_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning website
            $table->string('title', 150)->nullable();
            $table->enum('placement', ['header', 'home', 'sidebar', 'article', 'footer'])->nullable()->default('sidebar');
            $table->string('image', 255)->nullable();
            $table->string('link', 255)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->integer('display_order')->nullable();
            $table->unsignedBigInteger('clicks')->default(0);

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
        Schema::dropIfExists('advertisements');
    }
};
