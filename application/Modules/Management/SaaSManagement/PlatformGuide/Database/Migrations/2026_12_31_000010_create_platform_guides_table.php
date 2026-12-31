<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Central: how to use the system. Written by the platform owner, shown in the admin panel of the shops, per package. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('platform_guides')) {
            return;
        }
        Schema::create('platform_guides', function (Blueprint $table) {
            $table->id();
            $table->string('section', 20)->index();                 // Model::SECTIONS
            $table->json('title');                                  // {"bn": "...", "en": "..."}
            $table->json('body')->nullable();                       // plain text in both languages
            $table->string('video_url', 300)->nullable();
            $table->json('packages');                               // ["basic", "medium", "pro"]
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // A first set to start from: the owner edits, adds videos or removes what is not needed
        $now = now();
        foreach (require dirname(__DIR__) . '/Seeders/starter.php' as $i => [$section, $packages, $title, $body]) {
            DB::table('platform_guides')->insert([
                'section' => $section, 'packages' => json_encode($packages), 'title' => json_encode($title, JSON_UNESCAPED_UNICODE), 'body' => json_encode($body, JSON_UNESCAPED_UNICODE),
                'is_published' => true, 'sort_order' => ($i + 1) * 10, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_guides');
    }
};
