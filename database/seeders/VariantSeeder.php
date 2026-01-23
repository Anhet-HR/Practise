<?php

namespace Database\Seeders;

use App\Models\Variant;
use App\Models\VehicleModel;
use App\Models\FuelType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VariantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some vehicle models and fuel types for testing
        $vehicleModels = VehicleModel::with('fuelTypes')->take(3)->get();
        
        if ($vehicleModels->isEmpty()) {
            $this->command->info('No vehicle models found. Please seed vehicle models first.');
            return;
        }

        $variants = [
            ['name' => 'VXI', 'status' => 'active'],
            ['name' => 'ZXI', 'status' => 'active'],
            ['name' => 'Alpha', 'status' => 'active'],
            ['name' => 'Beta', 'status' => 'inactive'],
            ['name' => 'LX', 'status' => 'active'],
            ['name' => 'EX', 'status' => 'active'],
        ];

        foreach ($vehicleModels as $vehicleModel) {
            // Create 2 variants per vehicle model
            for ($i = 0; $i < 2; $i++) {
                if (!empty($variants)) {
                    $variantData = array_shift($variants);
                    
                    $variant = Variant::create([
                        'name' => $variantData['name'],
                        'vehicle_model_id' => $vehicleModel->id,
                        'status' => $variantData['status']
                    ]);

                    // Attach some fuel types from the vehicle model
                    $availableFuelTypes = $vehicleModel->fuelTypes;
                    if ($availableFuelTypes->count() > 0) {
                        $selectedFuelTypes = $availableFuelTypes->random(min($availableFuelTypes->count(), 2));
                        $variant->fuelTypes()->attach($selectedFuelTypes->pluck('id'));
                    }

                    $this->command->info("Created variant: {$variant->name} for {$vehicleModel->name}");
                }
            }
        }
    }
}
