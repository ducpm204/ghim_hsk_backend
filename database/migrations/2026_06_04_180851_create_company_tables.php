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
        if (! Schema::hasTable('companies')) {
            Schema::create('companies', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code')->unique();
                $table->string('address')->nullable();
                $table->string('phone')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('company_files')) {
            Schema::create('company_files', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');
                $table->string('name');
                $table->string('path');
                $table->string('mime_type');
                $table->bigInteger('size');
                $table->longText('extracted_text')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('company_conversations')) {
            Schema::create('company_conversations', function (Blueprint $table) {
                $table->string('id', 36)->primary();
                $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('title');
                $table->timestamps();

                $table->index(['company_id', 'user_id', 'updated_at']);
            });
        }

        if (! Schema::hasTable('company_conversation_messages')) {
            Schema::create('company_conversation_messages', function (Blueprint $table) {
                $table->string('id', 36)->primary();
                $table->string('conversation_id', 36)->index();
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('agent');
                $table->string('role', 25);
                $table->text('content');
                $table->text('attachments')->nullable();
                $table->text('tool_calls')->nullable();
                $table->text('tool_results')->nullable();
                $table->text('usage')->nullable();
                $table->text('meta')->nullable();
                $table->timestamps();

                $table->foreign('conversation_id')->references('id')->on('company_conversations')->onDelete('cascade');
                $table->index(['conversation_id', 'user_id', 'updated_at'], 'company_conv_msg_index');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_conversation_messages');
        Schema::dropIfExists('company_conversations');
        Schema::dropIfExists('company_files');
        Schema::dropIfExists('companies');
    }
};
