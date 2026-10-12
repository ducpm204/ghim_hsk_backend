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
        if (! Schema::hasTable('company_file_chunks')) {
            Schema::create('company_file_chunks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');
                $table->foreignId('company_file_id')->constrained('company_files')->onDelete('cascade');
                $table->longText('chunk_text');
                $table->json('embedding');
                $table->timestamps();

                $table->index(['company_id', 'company_file_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_file_chunks');
    }
};
