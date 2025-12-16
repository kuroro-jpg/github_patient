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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('unique_patient_id')->unique(); // System Rule: Unique ID
            $table->string('first_name');
            $table->string('last_name');
            $table->date('dob');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('contact_number');
            $table->string('address');
            $table->string('next_of_kin_name');
            $table->string('next_of_kin_contact');
            $table->enum('status', ['active', 'archived'])->default('active'); // Med Staff Rule: Archive not delete
            $table->timestamps();
        });

        // 3. Medical History / Conditions
        Schema::create('medical_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->text('condition_name');
            $table->text('notes')->nullable();
            $table->foreignId('updated_by')->constrained('users'); // System Rule: Record responsible user
            $table->timestamps();
        });

        // 4. Visits
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('attending_physician_id')->constrained('users');
            $table->dateTime('visit_date');
            $table->text('reason_for_visit');
            $table->text('diagnosis')->nullable();
            $table->text('treatment_plan')->nullable();
            $table->text('prescription')->nullable();
            $table->text('follow_up_instructions')->nullable();
            $table->timestamps();
        });

        // 5. Change Logs (System Admin Rule)
        Schema::create('change_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('action_type'); // e.g., UPDATE_PROFILE, ARCHIVE
            $table->unsignedBigInteger('target_id'); // Patient ID
            $table->text('details');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('change_logs');
        Schema::dropIfExists('visits');
        Schema::dropIfExists('medical_histories');
        Schema::dropIfExists('patients');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
