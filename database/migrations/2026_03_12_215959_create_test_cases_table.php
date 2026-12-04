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
        Schema::create('test_cases', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('module_id')->constrained()->onDelete('cascade');
            $table->string('code');
            $table->string('name');
            $table->date('date');
            $table->enum('status', ['PASS', 'FAIL'])->nullable();
            $table->string('enviroment');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['module_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_cases');
    }
};
