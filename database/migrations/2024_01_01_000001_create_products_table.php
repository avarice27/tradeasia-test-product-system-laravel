<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('hs_code')->nullable();
                $table->string('cas_number')->nullable();
                $table->string('image')->nullable();
                
                // Multi-language fields stored as JSON
                $table->json('name'); // {"en": "...", "id": "...", "zh": "..."}
                $table->json('description')->nullable();
                $table->json('application')->nullable();
                
                // SEO Meta fields (multi-language)
                $table->json('meta_title')->nullable();
                $table->json('meta_keyword')->nullable();
                $table->json('meta_description')->nullable();
                
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
                
                $table->index('hs_code');
                $table->index('cas_number');
                $table->index('is_active');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
