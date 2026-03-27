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
        Schema::create('data_records', function (Blueprint $table) {
            $table->id();
            $table->string('source', 100);
            $table->string('value');
            $table->string('processed_value')->nullable();
            $table->json('metadata')->nullable();
            $table->integer('processing_time')->nullable();
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index('source');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_records');
    }
};
?>
