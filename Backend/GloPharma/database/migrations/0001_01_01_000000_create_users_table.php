<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\SoftDeletes;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique()->comment('Code employé unique');
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();

            // Informations personnelles
            $table->string('phone', 20)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->text('address')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('national_id', 50)->nullable()->comment('CIN ou ID');

   

            // Rôle et permissions
            $table->enum('role', ['delegue', 'manager', 'admin', 'visitor'])->default('visitor');

            // Informations professionnelles
            $table->date('hire_date')->nullable();
            $table->enum('contract_type', ['permanent', 'temporary', 'freelance'])->default('permanent');
            $table->string('department', 50)->nullable();
            $table->decimal('monthly_target', 10, 2)->default(0);
            $table->decimal('commission_rate', 5, 2)->default(0)->comment('Taux de commission en %');

            // Véhicule de fonction
            $table->string('car_registration', 20)->nullable();
            $table->string('car_model', 50)->nullable();

            // Authentification et sécurité
            $table->string('fcm_token')->nullable()->comment('Token Firebase pour notifications');
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->integer('login_attempts')->default(0);
            $table->timestamp('locked_until')->nullable();

            // Géolocalisation
            $table->decimal('last_location_latitude', 10, 8)->nullable();
            $table->decimal('last_location_longitude', 11, 8)->nullable();
            $table->timestamp('last_location_updated_at')->nullable();

            // Paramètres et préférences
            $table->json('settings')->nullable()->comment('Paramètres utilisateur');

            // État du compte
            $table->boolean('is_active')->default(true);
            $table->boolean('must_change_password')->default(false);
            $table->timestamp('password_changed_at')->nullable();
            $table->softDeletes();

            // Indexation
            $table->index('role');
            $table->index(['is_active', 'role']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
