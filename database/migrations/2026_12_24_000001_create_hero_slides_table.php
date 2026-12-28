<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Home page hero slider: a photo with a dark layer, a title, a short text and up to two buttons. */
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $t) {
            $t->id();
            $t->string('image');
            $t->string('focus', 20)->default('center');      // which part of the photo stays in view: top | center | bottom
            $t->unsignedTinyInteger('overlay')->default(65);  // strength of the dark layer, 0–100
            $t->json('title')->nullable();
            $t->json('text')->nullable();
            $t->json('button_label')->nullable();
            $t->string('button_url')->nullable();
            $t->json('button2_label')->nullable();
            $t->string('button2_url')->nullable();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
