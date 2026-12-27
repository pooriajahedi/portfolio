<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table): void {
            // A product of my own, not client work: it is presented full width with its showcase.
            $table->boolean('is_own_product')->default(false);
            // {slides: [{title, title_en, text, text_en, image, image_en}], phone, phone_en}
            $table->json('showcase')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table): void {
            $table->dropColumn(['is_own_product', 'showcase']);
        });
    }
};
