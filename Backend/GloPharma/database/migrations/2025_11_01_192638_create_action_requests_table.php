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
        Schema::create('action_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('listing_id')->nullable()->constrained();
            $table->foreignId('product_id')->nullable()->constrained();
            $table->string('type');
            $table->text('objectif')->nullable();
            $table->decimal('budget',10,2)->default(0);
            $table->enum('status',['recu','non_realise','realise'])->default('recu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('action_requests');
    }
};
