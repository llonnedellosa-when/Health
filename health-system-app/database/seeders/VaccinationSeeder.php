<?php

namespace Database\Seeders;

use App\Models\Resident;
use App\Models\Vaccination;
use Illuminate\Database\Seeder;

class VaccinationSeeder extends Seeder
{
    public function run(): void
    {
        // Check if there are already vaccinations to avoid duplicates
        if (Vaccination::count() > 0) {
            $this->command->info('Vaccinations already exist. Skipping seeder.');
            return;
        }

        // Get the first resident
        $resident = Resident::first();
        
        if (!$resident) {
            $this->command->error('No resident found. Please run ResidentSeeder first.');
            return;
        }

        $this->command->info('Using resident: ' . $resident->full_name . ' (ID: ' . $resident->id . ')');

        $vaccinations = [
            [
                'resident_id' => $resident->id,
                'vaccination_date' => '2024-01-15',
                'vaccination_time' => '09:00:00',
                'vaccine_type' => 'covid',
                'vaccine_name' => 'Pfizer-BioNTech',
                'dose_number' => 1,
                'total_doses' => 2,
                'next_dose_date' => '2024-02-15',
                'status' => 'administered',
                'healthcare_provider' => 'Dr. Santos',
                'notes' => 'First dose administered'
            ],
            [
                'resident_id' => $resident->id,
                'vaccination_date' => '2024-02-15',
                'vaccination_time' => '10:30:00',
                'vaccine_type' => 'covid',
                'vaccine_name' => 'Pfizer-BioNTech',
                'dose_number' => 2,
                'total_doses' => 2,
                'next_dose_date' => null,
                'status' => 'administered',
                'healthcare_provider' => 'Dr. Santos',
                'notes' => 'Second dose completed'
            ],
            [
                'resident_id' => $resident->id,
                'vaccination_date' => '2024-03-10',
                'vaccination_time' => '14:00:00',
                'vaccine_type' => 'flu',
                'vaccine_name' => 'Influenza Vaccine',
                'dose_number' => 1,
                'total_doses' => 1,
                'next_dose_date' => '2025-03-10',
                'status' => 'administered',
                'healthcare_provider' => 'Nurse Cruz',
                'notes' => 'Annual flu vaccine'
            ],
            [
                'resident_id' => $resident->id,
                'vaccination_date' => '2024-04-05',
                'vaccination_time' => '11:00:00',
                'vaccine_type' => 'pneumonia',
                'vaccine_name' => 'Pneumococcal Vaccine',
                'dose_number' => 1,
                'total_doses' => 1,
                'next_dose_date' => null,
                'status' => 'administered',
                'healthcare_provider' => 'Dr. Reyes',
                'notes' => 'Pneumonia vaccine for senior'
            ],
            [
                'resident_id' => $resident->id,
                'vaccination_date' => '2024-05-20',
                'vaccination_time' => '08:45:00',
                'vaccine_type' => 'hepatitis',
                'vaccine_name' => 'Hepatitis B Vaccine',
                'dose_number' => 1,
                'total_doses' => 3,
                'next_dose_date' => '2024-06-20',
                'status' => 'administered',
                'healthcare_provider' => 'Dr. Gomez',
                'notes' => 'Hepatitis B vaccine series started'
            ]
        ];

        $createdCount = 0;
        foreach ($vaccinations as $data) {
            try {
                Vaccination::create($data);
                $createdCount++;
            } catch (\Exception $e) {
                $this->command->error('Failed to create vaccination: ' . $e->getMessage());
            }
        }

        $this->command->info('Successfully created ' . $createdCount . ' vaccination records for ' . $resident->full_name);
    }
}