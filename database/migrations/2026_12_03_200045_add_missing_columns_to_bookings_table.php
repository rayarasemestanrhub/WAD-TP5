<?php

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
    Schema::table('bookings', function (Blueprint $table) {
        if (!Schema::hasColumn('bookings', 'user_id')) {
            $table->foreignId('user_id')->nullable()->after('id');
        }
        if (!Schema::hasColumn('bookings', 'car_id')) {
            $table->foreignId('car_id')->nullable()->after('user_id');
        }
        if (!Schema::hasColumn('bookings', 'driver_id')) {
            $table->foreignId('driver_id')->nullable()->after('car_id');
        }
        if (!Schema::hasColumn('bookings', 'package')) {
            $table->string('package')->nullable()->after('driver_id');
        }
        if (!Schema::hasColumn('bookings', 'name')) {
            $table->string('name')->nullable()->after('package');
        }
        if (!Schema::hasColumn('bookings', 'phone')) {
            $table->string('phone')->nullable()->after('name');
        }
        if (!Schema::hasColumn('bookings', 'rental_date')) {
            $table->date('rental_date')->nullable()->after('phone');
        }
        if (!Schema::hasColumn('bookings', 'duration')) {
            $table->integer('duration')->default(1)->after('rental_date');
        }
        if (!Schema::hasColumn('bookings', 'pickup_location')) {
            $table->string('pickup_location')->nullable()->after('duration');
        }
        if (!Schema::hasColumn('bookings', 'special_request')) {
            $table->text('special_request')->nullable()->after('pickup_location');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            //
        });
    }
};
