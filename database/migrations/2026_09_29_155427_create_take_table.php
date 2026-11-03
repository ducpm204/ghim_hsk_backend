<?php

declare(strict_types=1);

use App\Enums\TakeStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('take', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('quiz_id')->constrained('quiz')->onDelete('cascade');
            $table->enum('status', TakeStatus::getValues())->default(TakeStatus::NOT_STARTED);
            $table->smallInteger('score')->default(0);
            $table->boolean('published')->default(false);
            $table->dateTime('started_at')->nullable();
            $table->dateTime('finished_at')->nullable();
            $table->text('content')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('user_id', 'idx_take_user');
            $table->index('quiz_id', 'idx_take_quiz');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('take');
    }
};
