<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->char('visitor_hash', 64);          // hash anonim IP + user agent + salt harian
            $table->string('path');
            $table->date('visited_on');                // tanggal menurut Asia/Jakarta
            $table->timestamp('created_at')->useCurrent();

            $table->index(['visited_on', 'visitor_hash']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};
