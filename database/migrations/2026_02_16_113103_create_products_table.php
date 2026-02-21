<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // id esterno dal crawler (utile per upsert)
            $table->unsignedBigInteger('external_id')->nullable()->index();

            $table->string('title');
            $table->decimal('price', 10, 2)->nullable();
            $table->string('currency', 3)->nullable()->default('EUR');

            $table->text('description')->nullable();

            // campi di classificazione
            $table->string('category')->nullable();
            $table->string('platform')->nullable();
            $table->string('developer')->nullable();
            $table->string('type')->nullable();

            $table->string('source_url')->nullable();

            $table->timestamps();

            $table->unique(['external_id'], 'products_external_id_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
