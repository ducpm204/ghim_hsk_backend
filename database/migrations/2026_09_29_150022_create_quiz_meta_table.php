<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_meta', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('quiz_id')->constrained('quiz')->onDelete('cascade');
            $table->string('key', 50);
            $table->text('content')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('quiz_id', 'idx_meta_quiz');
            $table->unique(['quiz_id', 'key'], 'uq_quiz_meta');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_meta');
    }
};
