<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Per-slide look: a phone photo, layer colour and style, text position and colour, button styles. */
    public function up(): void
    {
        Schema::table('hero_slides', function (Blueprint $t) {
            $t->string('image_mobile')->nullable()->after('image');
            $t->string('overlay_color', 9)->default('#141011')->after('overlay');
            $t->string('overlay_style', 10)->default('side')->after('overlay_color');   // side | full | bottom
            $t->string('align', 10)->default('start')->after('overlay_style');          // start | center | end
            $t->string('text_color', 9)->default('#ffffff')->after('align');
            $t->string('button_style', 10)->default('primary')->after('button_url');    // primary | light | outline | dark
            $t->string('button2_style', 10)->default('light')->after('button2_url');
        });
    }

    public function down(): void
    {
        Schema::table('hero_slides', function (Blueprint $t) {
            $t->dropColumn(['image_mobile', 'overlay_color', 'overlay_style', 'align', 'text_color', 'button_style', 'button2_style']);
        });
    }
};
