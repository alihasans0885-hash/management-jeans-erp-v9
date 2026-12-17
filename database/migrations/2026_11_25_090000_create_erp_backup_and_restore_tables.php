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
        Schema::create('erp_backups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('filename');
            $table->string('type', 50)->default('full'); // 'full', 'database_only', 'database_files'
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('formatted_size', 50)->default('0 B');
            $table->string('disk', 50)->default('local');
            $table->string('file_path');
            $table->string('checksum', 128)->nullable();
            $table->string('status', 50)->default('completed'); // 'completed', 'failed', 'verified'
            $table->string('integrity_status', 50)->default('valid'); // 'valid', 'verified', 'compromised'
            $table->unsignedInteger('tables_count')->default(0);
            $table->unsignedInteger('records_count')->default(0);
            $table->unsignedInteger('files_count')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('erp_restores', function (Blueprint $table) {
            $table->id();
            $table->string('backup_name');
            $table->string('backup_filename');
            $table->timestamp('backup_created_at')->nullable();
            $table->string('restore_type', 50)->default('full'); // 'database_only', 'database_files', 'full'
            $table->string('status', 50)->default('completed'); // 'completed', 'failed', 'reverted'
            $table->unsignedBigInteger('safety_backup_id')->nullable();
            $table->string('safety_backup_path')->nullable();
            $table->foreignId('initiated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('tables_restored')->default(0);
            $table->unsignedInteger('files_restored')->default(0);
            $table->string('validation_status', 50)->default('verified');
            $table->json('details')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('erp_restores');
        Schema::dropIfExists('erp_backups');
    }
};
