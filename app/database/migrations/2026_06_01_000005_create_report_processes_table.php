<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_processes', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('pid');
            $table->timestamp('start_datetime')->useCurrent();
            $table->unsignedInteger('exec_time')->default(0);
            $table->foreignId('process_status_id')->constrained('process_statuses');
            $table->string('file_save_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_processes');
    }
};
