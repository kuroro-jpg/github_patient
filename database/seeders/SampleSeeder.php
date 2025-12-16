<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | ASSUMPTION
        |--------------------------------------------------------------------------
        | users table already has at least:
        | ID 1 = Admin / Staff
        | ID 2 = Physician
        */

        /* =========================
         * PATIENTS
         * ========================= */
        DB::table('patients')->insert([
            [
                'unique_patient_id' => 'PAT-' . Str::upper(Str::random(8)),
                'first_name' => 'Juan',
                'last_name' => 'Dela Cruz',
                'dob' => '1995-04-15',
                'gender' => 'male',
                'contact_number' => '09171234567',
                'address' => 'Naga City, Camarines Sur',
                'next_of_kin_name' => 'Maria Dela Cruz',
                'next_of_kin_contact' => '09179876543',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'unique_patient_id' => 'PAT-' . Str::upper(Str::random(8)),
                'first_name' => 'Ana',
                'last_name' => 'Santos',
                'dob' => '2000-10-22',
                'gender' => 'female',
                'contact_number' => '09223334444',
                'address' => 'Iriga City, Camarines Sur',
                'next_of_kin_name' => 'Pedro Santos',
                'next_of_kin_contact' => '09112223333',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'unique_patient_id' => 'PAT-' . Str::upper(Str::random(8)),
                'first_name' => 'Mark',
                'last_name' => 'Reyes',
                'dob' => '1988-07-09',
                'gender' => 'male',
                'contact_number' => '09335556666',
                'address' => 'Legazpi City, Albay',
                'next_of_kin_name' => 'Liza Reyes',
                'next_of_kin_contact' => '09336667777',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'unique_patient_id' => 'PAT-' . Str::upper(Str::random(8)),
                'first_name' => 'Grace',
                'last_name' => 'Villanueva',
                'dob' => '1979-02-18',
                'gender' => 'female',
                'contact_number' => '09445556666',
                'address' => 'Daet, Camarines Norte',
                'next_of_kin_name' => 'Joel Villanueva',
                'next_of_kin_contact' => '09446667777',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'unique_patient_id' => 'PAT-' . Str::upper(Str::random(8)),
                'first_name' => 'Kevin',
                'last_name' => 'Morales',
                'dob' => '2003-12-05',
                'gender' => 'other',
                'contact_number' => '09558889999',
                'address' => 'Sorsogon City, Sorsogon',
                'next_of_kin_name' => 'Rosa Morales',
                'next_of_kin_contact' => '09557778888',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /* =========================
         * MEDICAL HISTORIES
         * ========================= */
        DB::table('medical_histories')->insert([
            [
                'patient_id' => 1,
                'condition_name' => 'Hypertension',
                'notes' => 'Patient experiences occasional dizziness.',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 2,
                'condition_name' => 'Asthma',
                'notes' => 'Uses inhaler during cold weather.',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 3,
                'condition_name' => 'Type 2 Diabetes',
                'notes' => 'On oral medication, diet monitored.',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 4,
                'condition_name' => 'Arthritis',
                'notes' => 'Joint pain especially in the mornings.',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 5,
                'condition_name' => 'Anemia',
                'notes' => 'Low hemoglobin levels noted.',
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /* =========================
         * VISITS
         * ========================= */
        DB::table('visits')->insert([
            [
                'patient_id' => 1,
                'attending_physician_id' => 2,
                'visit_date' => Carbon::now()->subDays(10),
                'reason_for_visit' => 'High blood pressure check',
                'diagnosis' => 'Stage 1 Hypertension',
                'treatment_plan' => 'Lifestyle changes and monitoring',
                'prescription' => 'Amlodipine 5mg daily',
                'follow_up_instructions' => 'Return after 1 month',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 2,
                'attending_physician_id' => 2,
                'visit_date' => Carbon::now()->subDays(7),
                'reason_for_visit' => 'Difficulty breathing',
                'diagnosis' => 'Asthma exacerbation',
                'treatment_plan' => 'Continue inhaler use',
                'prescription' => 'Salbutamol inhaler',
                'follow_up_instructions' => 'Follow up if symptoms worsen',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 3,
                'attending_physician_id' => 2,
                'visit_date' => Carbon::now()->subDays(5),
                'reason_for_visit' => 'Routine blood sugar test',
                'diagnosis' => 'Elevated blood glucose',
                'treatment_plan' => 'Diet control and medication',
                'prescription' => 'Metformin 500mg',
                'follow_up_instructions' => 'Monthly check-up',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 4,
                'attending_physician_id' => 2,
                'visit_date' => Carbon::now()->subDays(3),
                'reason_for_visit' => 'Joint pain',
                'diagnosis' => 'Osteoarthritis',
                'treatment_plan' => 'Pain management',
                'prescription' => 'Paracetamol as needed',
                'follow_up_instructions' => 'Physical therapy advised',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_id' => 5,
                'attending_physician_id' => 2,
                'visit_date' => Carbon::now()->subDays(1),
                'reason_for_visit' => 'Fatigue and weakness',
                'diagnosis' => 'Iron deficiency anemia',
                'treatment_plan' => 'Iron supplementation',
                'prescription' => 'Ferrous sulfate',
                'follow_up_instructions' => 'Repeat CBC after 2 weeks',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /* =========================
         * CHANGE LOGS
         * ========================= */
        DB::table('change_logs')->insert([
            [
                'user_id' => 1,
                'action_type' => 'CREATE_PROFILE',
                'target_id' => 1,
                'details' => 'Created patient record for Juan Dela Cruz',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'action_type' => 'UPDATE_MEDICAL_HISTORY',
                'target_id' => 3,
                'details' => 'Updated diabetes condition notes',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'action_type' => 'ADD_VISIT',
                'target_id' => 4,
                'details' => 'Recorded arthritis consultation',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'action_type' => 'ADD_VISIT',
                'target_id' => 5,
                'details' => 'Recorded anemia consultation',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'action_type' => 'VERIFY_PROFILE',
                'target_id' => 2,
                'details' => 'Verified demographic information',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
