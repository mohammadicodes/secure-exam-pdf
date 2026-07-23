<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('exam_documents', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->string('status', 20)->index();
            $table->string('source_path');
            $table->string('output_path')->nullable();
            $table->char('fingerprint', 64)->unique();
            $table->text('access_token');
            $table->unsignedSmallInteger('page_count')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamp('completed_at')->nullable()->index();
            $table->timestamps();
        });
    }
    public function down(): void {Schema::dropIfExists('exam_documents');}
};
