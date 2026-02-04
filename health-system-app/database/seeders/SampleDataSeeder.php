<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;

class SampleDataSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@barangayhealth.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
        ]);

        // Generate 50 residents
        $residents = [];
        $firstNames = ['Juan', 'Maria', 'Jose', 'Ana', 'Pedro', 'Sofia', 'Miguel', 'Carmen', 'Roberto', 'Elena'];
        $lastNames = ['Dela Cruz', 'Santos', 'Lim', 'Reyes', 'Gomez', 'Tan', 'Fernandez', 'Torres', 'Castro', 'Ramos'];
        
        for ($i = 1; $i <= 50; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $birthYear = rand(1950, 2010);
            $birthMonth = rand(1, 12);
            $birthDay = rand(1, 28);
            
            $residents[] = [
                'resident_id' => 'BR-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'first_name' => $firstName,
                'last_name' => $lastName,
                'date_of_birth' => Carbon::create($birthYear, $birthMonth, $birthDay)->format('Y-m-d'),
                'gender' => rand(0, 1) ? 'male' : 'female',
                'contact_number' => '09' . rand(100000000, 999999999),
                'address' => 'House No. ' . $i . ', Barangay Street',
                'civil_status' => ['single', 'married'][rand(0, 1)],
                'occupation' => ['Farmer', 'Teacher', 'Driver', 'Business'][rand(0, 3)],
                'medical_history' => rand(0, 1) ? 'Hypertension' : 'None',
                'allergies' => rand(0, 1) ? 'None' : 'Penicillin',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        DB::table('residents')->insert($residents);

        // Generate Clinic Visits
        $clinicVisits = [];
        
        for ($i = 1; $i <= 100; $i++) {
            $residentId = rand(1, 50);
            $visitDate = Carbon::now()->subDays(rand(0, 180));
            
            $clinicVisits[] = [
                'resident_id' => $residentId,
                'visit_date' => $visitDate->format('Y-m-d'),
                'visit_time' => rand(8, 16) . ':00:00',
                'visit_type' => ['consultation', 'follow_up'][rand(0, 1)],
                'symptoms' => 'Fever and cough',
                'diagnosis' => 'Common cold',
                'prescription' => 'Paracetamol 500mg',
                'blood_pressure' => '120/80',
                'temperature' => 37.5,
                'weight' => rand(50, 80),
                'height' => rand(1.5, 1.8),
                'notes' => 'Follow up if symptoms persist',
                'created_at' => $visitDate,
                'updated_at' => $visitDate,
            ];
        }
        
        DB::table('clinic_visits')->insert($clinicVisits);

        // Generate Inventory Items
        $inventoryItems = [];
        $medicines = [
            ['Paracetamol', 'Biogesic', 2.50, 100, 50],
            ['Losartan', 'Cozaar', 8.75, 200, 100],
            ['Amoxicillin', 'Amoxil', 4.50, 150, 75],
        ];
        
        foreach ($medicines as $index => $medicine) {
            $inventoryItems[] = [
                'item_code' => 'MED-' . ($index + 1),
                'item_name' => $medicine[0],
                'brand' => $medicine[1],
                'category' => 'medicine',
                'current_stock' => $medicine[3],
                'minimum_stock' => $medicine[4],
                'unit' => 'tablets',
                'unit_price' => $medicine[2],
                'expiry_date' => Carbon::now()->addYears(2)->format('Y-m-d'),
                'storage_location' => 'Cabinet A',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        // Add low stock items
        $inventoryItems[] = [
            'item_code' => 'MED-4',
            'item_name' => 'Mefenamic Acid',
            'brand' => 'Dolfenal',
            'category' => 'medicine',
            'current_stock' => 10,
            'minimum_stock' => 100,
            'unit' => 'tablets',
            'unit_price' => 3.25,
            'expiry_date' => Carbon::now()->addYears(1)->format('Y-m-d'),
            'storage_location' => 'Cabinet A',
            'created_at' => now(),
            'updated_at' => now(),
        ];
        
        DB::table('inventory')->insert($inventoryItems);

        // Generate Appointments
        $appointments = [];
        
        for ($i = 1; $i <= 20; $i++) {
            $residentId = rand(1, 50);
            $appointmentDate = Carbon::now()->addDays(rand(-2, 7));
            
            $appointments[] = [
                'resident_id' => $residentId,
                'appointment_date' => $appointmentDate->format('Y-m-d'),
                'appointment_time' => rand(8, 16) . ':00:00',
                'purpose' => ['checkup', 'consultation'][rand(0, 1)],
                'notes' => 'Regular checkup',
                'status' => ['scheduled', 'confirmed'][rand(0, 1)],
                'created_at' => $appointmentDate->subDays(rand(1, 3)),
                'updated_at' => $appointmentDate,
            ];
        }
        
        DB::table('appointments')->insert($appointments);

        $this->command->info('Sample data seeded successfully!');
    }
}