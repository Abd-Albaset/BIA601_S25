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
        Schema::table('products', function (Blueprint $table) {
            $table->string('brand_en')->nullable()->after('thumbnail');
            $table->string('brand_ar')->nullable()->after('brand_en');

            $table->string('model_en')->nullable()->after('brand_ar');
            $table->string('model_ar')->nullable()->after('model_en');

            $table->string('location_en')->nullable()->after('model_ar');
            $table->string('location_ar')->nullable()->after('location_en');

            $table->year('mfd')->nullable()->after('location_ar');

            $table->string('status_en')->nullable()->after('mfd');
            $table->string('status_ar')->nullable()->after('status_en');
            $table->string('engine_type')->nullable()->after('status_ar');

            $table->string('engine_power')->nullable()->after('engine_type');
            $table->string('odometer_reading')->nullable()->after('engine_power');
            $table->decimal('price', 8, 2)->nullable()->after('odometer_reading');

            $table->string('marketing_phrase_en')->nullable()->after('price');
            $table->string('marketing_phrase_ar')->nullable()->after('marketing_phrase_en');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('brand');
            $table->dropColumn('model');
            $table->dropColumn('location');
            $table->dropColumn('mfd');
            $table->dropColumn('status');
            $table->dropColumn('engine_type');
            $table->dropColumn('engine_power');
            $table->dropColumn('odometer_reading');
            $table->dropColumn('price');
            $table->dropColumn('marketing_phrase');
        });
    }
};
