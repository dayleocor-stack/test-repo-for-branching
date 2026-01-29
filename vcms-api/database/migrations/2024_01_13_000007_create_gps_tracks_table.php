<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gps_tracks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('enforcer_id');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 10, 8);
            $table->decimal('accuracy', 8, 2)->nullable();
            $table->string('device_id')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('tracked_at');
            $table->timestamps();

            $table->foreign('enforcer_id')->references('id')->on('users')->cascadeOnDelete();
            $table->index(['enforcer_id', 'tracked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gps_tracks');
    }
};
