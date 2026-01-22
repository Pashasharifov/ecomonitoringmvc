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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->foreignId('utilizer_id')->constrained("utilizers")->onDelete('cascade');
            $table->foreignId('car_id')->constrained("cars")->onDelete('cascade');
            $table->boolean("special_case")->default(false);
            $table->dateTime('special_case_date')->nullable();
            $table->text('special_case_type')->nullable();
            $table->string('special_case_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
