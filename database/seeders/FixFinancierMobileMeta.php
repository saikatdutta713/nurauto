<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class FixFinancierMobileMeta extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $financiers = User::role('financier')->with('metas')->get();

        foreach ($financiers as $financier) {
            $mobile = $financier->getMeta('mobile');
            if ($mobile) {
                // Check if 'phone' meta already exists
                $existingPhone = $financier->getMeta('phone');
                if (!$existingPhone) {
                    Log::info("Migrating mobile to phone for user {$financier->id}");
                    $financier->setMeta('phone', $mobile);
                }
            } else {
                 // Try getting from 'phone' to 'mobile' just in case
                 $phone = $financier->getMeta('phone');
                 if ($phone) {
                    $financier->setMeta('mobile', $phone);
                 }
            }
        }
    }
}
