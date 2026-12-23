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
        Schema::create('service_areas', function (Blueprint $table) {
            $table->id();
            $table->integer('sequence')->default(0);
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('region_label')->nullable();
            $table->json('sub_areas')->nullable();
            $table->string('headline_ina')->nullable();
            $table->string('headline_eng')->nullable();
            $table->string('meta_title_ina')->nullable();
            $table->string('meta_title_eng')->nullable();
            $table->text('meta_description_ina')->nullable();
            $table->text('meta_description_eng')->nullable();
            $table->string('property_types_ina')->nullable();
            $table->string('property_types_eng')->nullable();
            $table->string('technical_focus_ina')->nullable();
            $table->string('technical_focus_eng')->nullable();
            $table->string('response_time_ina')->nullable();
            $table->string('response_time_eng')->nullable();
            $table->text('description_ina')->nullable();
            $table->text('description_eng')->nullable();
            $table->json('faqs_ina')->nullable();
            $table->json('faqs_eng')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_areas');
    }
};
