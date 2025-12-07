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
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('half_day')->default(false);
            $table->enum('period', ['matin','apres_midi'])->nullable();
            $table->enum('reason', ['trajet','reunion','congres','formation','maladie','affaire_personnel']);
            $table->text('notes')->nullable();
            $table->text('remarque_admin')->nullable();
            $table->enum('status', ['accepté','en_cours','refus']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
