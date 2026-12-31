<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/NewsManagement/ReaderMessage/Database/create_reader_messages_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reader_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning website
            $table->string('name', 150)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->enum('message_type', ['general', 'news_tip', 'correction', 'advertising'])->nullable()->default('general');
            $table->enum('message_status', ['new', 'seen', 'answered', 'closed'])->nullable()->default('new');
            $table->text('message')->nullable();
            $table->text('note')->nullable();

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
        Schema::dropIfExists('reader_messages');
    }
};
