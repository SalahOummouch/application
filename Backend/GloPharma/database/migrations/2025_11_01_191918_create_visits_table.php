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
        Schema::create('visits', function (Blueprint $table) {
            $table->id();

            // Relations principales
            $table->foreignId('cycle_id')->constrained();
            $table->foreignId('user_id')->constrained(); 
            $table->foreignId('listing_id')->constrained(); 
            $table->foreignId('user_accompagnant_id')->nullable()->constrained('users'); 
            // Type de visite
            $table->enum('visite_type', ['face to face','en double','accompagné'])->default('face to face');

            // Date & heure
            $table->dateTime('date_visit')->nullable();

            // 📍 Localisation
            $table->decimal('user_latitude', 10, 7)->nullable();
            $table->decimal('user_longitude', 10, 7)->nullable();
            $table->float('distance_meters')->nullable();
            $table->boolean('admin_pending')->default(false);

            // 👤 Interlocuteur
            $table->string('interlocuteur')->nullable();
            $table->string('role')->nullable();

            // ✅ Drapeaux booléens
            $table->boolean('rupture_stock')->default(false);
            $table->boolean('marche_direct')->default(false);
            $table->boolean('objection')->default(false);
            $table->boolean('important')->default(false);

            // 🕒 Informations de visite
            $table->integer('elapsed_time')->default(0);
            $table->json('proposed_meds')->nullable();
            $table->json('requested_meds')->nullable();
            $table->json('results')->nullable();
            $table->text('notes')->nullable();

            // ✅ Statut de la visite
            $table->enum('status', ['valide','invalide','double','non_realisee'])->default('valide');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};