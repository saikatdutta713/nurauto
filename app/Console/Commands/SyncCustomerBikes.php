<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Bike;
use App\Models\Vehicle;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;

class SyncCustomerBikes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bikes:sync-customers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync existing customers vehicle meta data to the bikes table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting bike sync for customers...');

        // Get all users with 'customer' role
        $customers = User::role('customer')->get();

        $count = 0;
        $updated = 0;

        foreach ($customers as $customer) {
            $count++;
            
            // Check if customer already has a bike in 'bikes' table
            if (Bike::where('user_id', $customer->id)->exists()) {
                $this->line("Skipping User ID {$customer->id} ({$customer->name}) - Bike already exists.");
                continue;
            }

            // Check if customer has vehicle_id in meta
            $vehicleId = $customer->getMeta('vehicle_id');

            if (!$vehicleId) {
                // FALLBACK: Try finding via Lead -> Vehicle
                // Match by Phone since user_id column doesn't exist on leads (based on error)
                $phone = $customer->getMeta('phone');
                $lead = null;

                if ($phone) {
                    $lead = \App\Models\Lead::where('phone', $phone)->latest()->first();
                }

                if ($lead) {
                    $vehicleFromLead = Vehicle::where('lead_id', $lead->id)->first();
                    if ($vehicleFromLead) {
                        $vehicle = $vehicleFromLead;
                         $this->info("User ID {$customer->id} - Found vehicle via Lead #{$lead->id} (Matched Phone: {$phone})");
                    } else {
                        // FALLBACK 2: Check if Chassis No is in meta
                        $chassisNo = $customer->getMeta('chassis_no');
                        if ($chassisNo) {
                             $vehicleFromChassis = Vehicle::where('chassis_no', $chassisNo)->first();
                             if ($vehicleFromChassis) {
                                 $vehicle = $vehicleFromChassis;
                                 $this->info("User ID {$customer->id} - Found vehicle via Meta Chassis No: {$chassisNo}");
                             } else {
                                 $this->warn("User ID {$customer->id} - Lead found but no linked vehicle. Meta Chassis {$chassisNo} not found in Vehicles table.");
                                 continue;
                             }
                        } else {
                            $this->warn("User ID {$customer->id} ({$customer->name}) - No vehicle_id in meta AND no vehicle linked to matched Lead AND no chassis_no in meta.");
                            continue;
                        }
                    }
                } else {
                     // FALLBACK 3: Check Chassis No even if no Lead
                     $chassisNo = $customer->getMeta('chassis_no');
                     if ($chassisNo) {
                         $vehicleFromChassis = Vehicle::where('chassis_no', $chassisNo)->first();
                         if ($vehicleFromChassis) {
                             $vehicle = $vehicleFromChassis;
                             $this->info("User ID {$customer->id} - Found vehicle via Meta Chassis No: {$chassisNo} (No Lead matched)");
                         } else {
                             $this->warn("User ID {$customer->id} - No Lead. Meta Chassis {$chassisNo} not found in Vehicles table.");
                             continue;
                         }
                     } else {
                         $this->warn("User ID {$customer->id} ({$customer->name}) - No vehicle_id in meta AND no Lead found matches phone: {$phone} AND no chassis_no in meta.");
                         continue;
                     }
                }
            } else {
                $vehicle = Vehicle::find($vehicleId);
                if (!$vehicle) {
                    $this->error("User ID {$customer->id} ({$customer->name}) - Vehicle ID {$vehicleId} not found in DB.");
                    continue;
                }
            }

            // Determine Bike Category and CC based on model if possible, or use defaults
            $category = 'Normal';
            $cc = 100;

            // Simple heuristic to guess category/cc (Optional, can be improved)
            if (stripos($vehicle->model, 'Scooter') !== false || stripos($vehicle->model, 'Activa') !== false || stripos($vehicle->model, 'Dio') !== false) {
                $category = 'Scooter';
                $cc = 110;
            } elseif (stripos($vehicle->model, 'Sports') !== false || stripos($vehicle->model, 'Pulsar') !== false || stripos($vehicle->model, 'Apache') !== false || stripos($vehicle->model, 'R15') !== false || stripos($vehicle->model, 'KTM') !== false) {
                $category = 'Sports';
                $cc = 150;
            } elseif (stripos($vehicle->model, 'Bullet') !== false || stripos($vehicle->model, 'Classic') !== false || stripos($vehicle->model, 'Himalayan') !== false) {
                $category = 'Cruiser';
                $cc = 350;
            }

            // Create Bike Record
            Bike::create([
                'user_id'       => $customer->id,
                'bike_name'     => $vehicle->make,
                'bike_model'    => $vehicle->model,
                'bike_number'   => $vehicle->chassis_no ?? 'UNKNOWN',
                'bike_category' => $category,
                'bike_cc'       => $cc,
            ]);

            $this->info("Synced bike for User ID {$customer->id} ({$customer->name}): {$vehicle->make} {$vehicle->model}");
            $updated++;
        }

        $this->info("Sync Complete. Checked {$count} customers. Added {$updated} bikes.");
    }
}
