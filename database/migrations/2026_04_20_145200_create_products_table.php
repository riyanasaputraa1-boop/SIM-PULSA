c:\Users\riyan\AppData\Local\Packages\5319275A.WhatsAppDesktop_cv1g1gvanyjgm\LocalState\sessions\C1677EB341E333F09D8C5E53EB5B7FA032CF8125\transfers\2026-17\WhatsApp Image 2026-04-25 at 22.32.05.jpegc:\Users\riyan\AppData\Local\Packages\5319275A.WhatsAppDesktop_cv1g1gvanyjgm\LocalState\sessions\C1677EB341E333F09D8C5E53EB5B7FA032CF8125\transfers\2026-17\WhatsApp Image 2026-04-25 at 22.32.05.jpeg<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('providers')->onDelete('cascade');
            $table->string('name');
            $table->enum('type', ['pulsa', 'data']);
            $table->integer('nominal');
            $table->integer('price');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
