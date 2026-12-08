<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instrument_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('calculation_type', ['pivot', 'fibonacci']);
            $table->date('calculation_date');
            $table->decimal('high', 20, 6);
            $table->decimal('low', 20, 6);
            $table->decimal('close', 20, 6)->nullable();
            $table->enum('trend', ['uptrend', 'downtrend'])->nullable();
            $table->json('result');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['calculation_type', 'calculation_date']);
            $table->index(['instrument_id', 'calculation_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculations');
    }
};
