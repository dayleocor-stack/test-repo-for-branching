<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clamping_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('enforcer_id');
            $table->string('license_plate');
            $table->string('vehicle_brand');
            $table->string('vehicle_model');
            $table->string('vehicle_color');
            $table->text('description')->nullable();
            $table->enum('status', ['recorded', 'clamped', 'released', 'paid'])->default('recorded');
            $table->enum('violation_type', ['no_parking', 'expired_meter', 'reserved_spot', 'handicap_violation', 'other'])->default('other');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 10, 8);
            $table->unsignedBigInteger('zone_id')->nullable();
            $table->string('ticket_number')->unique()->nullable();
            $table->string('photo')->nullable();
            $table->timestamp('clamped_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->text('release_reason')->nullable();
            $table->unsignedBigInteger('released_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('enforcer_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('zone_id')->references('id')->on('parking_zones')->nullOnDelete();
            $table->foreign('released_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clamping_records');
    }
};
