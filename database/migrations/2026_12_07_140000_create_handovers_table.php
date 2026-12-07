<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('handovers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_shift_id')->constrained('shifts')->restrictOnDelete();
            $table->foreignId('to_shift_id')->constrained('shifts')->restrictOnDelete();
            $table->text('performed_work');
            $table->text('unfinished_work');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('handed_over_at')->index();
            $table->timestamps();
        });

        Schema::create('handover_issue', function (Blueprint $table) {
            $table->foreignId('handover_id')->constrained()->cascadeOnDelete();
            $table->foreignId('issue_id')->constrained()->restrictOnDelete();
            $table->primary(['handover_id', 'issue_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('handover_issue');
        Schema::dropIfExists('handovers');
    }
};
