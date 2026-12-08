<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('instruments', function (Blueprint $table) {
            $table->id();
            $table->string('symbol',20)->unique();
            $table->string('name',100);
            $table->enum('market_type',['Forex','Commodity','Index','Crypto','Stock']);
            $table->string('currency',10)->default('USD');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['market_type','is_active']);
        });
    }
    public function down(): void { Schema::dropIfExists('instruments'); }
};
