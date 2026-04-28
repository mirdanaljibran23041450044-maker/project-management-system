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
        Schema::create('risks', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->string('description');
            $table->integer('severity'); // 1-10
            $table->integer('occurrence'); // 1-10
            $table->integer('detection'); // 1-10
            $table->integer('rpn_score'); // Severity * Occurrence * Detection
            $table->text('mitigation_plan')->nullable();
            $table->enum('status', ['open', 'mitigated', 'closed'])->default('open');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risks');
    }
};
