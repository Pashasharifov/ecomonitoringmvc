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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('utilizer_id')->nullable()->constrained("utilizers")->onDelete('cascade');
            $table->enum('status', ['pending', 'collected', 'delivered'])->default('pending');
            $table->boolean("special_case")->default(false);
            $table->dateTime('special_case_date')->nullable();
            $table->text('special_case_type')->nullable();
            $table->string('special_case_note')->nullable();
            $table->timestamp('collected_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
