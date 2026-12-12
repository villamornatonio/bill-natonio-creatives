<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analytics_page_daily', function (Blueprint $table) {
            $table->date('date');
            $table->string('path');
            $table->unsignedBigInteger('page_views')->default(0);
            $table->timestamps();
            $table->primary(['date', 'path']);
            $table->index(['date', 'page_views']);
        });

        Schema::create('analytics_referrer_daily', function (Blueprint $table) {
            $table->date('date');
            $table->string('referrer_host');
            $table->unsignedBigInteger('visits')->default(0);
            $table->timestamps();
            $table->primary(['date', 'referrer_host']);
            $table->index(['date', 'visits']);
        });

        Schema::create('analytics_visitor_daily', function (Blueprint $table) {
            $table->date('date');
            $table->string('path');
            $table->char('visitor_hash', 64);
            $table->primary(['date', 'path', 'visitor_hash']);
            $table->index(['date', 'visitor_hash']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_visitor_daily');
        Schema::dropIfExists('analytics_referrer_daily');
        Schema::dropIfExists('analytics_page_daily');
    }
};
