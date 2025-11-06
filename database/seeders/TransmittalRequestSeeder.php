<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TransmittalModel;
use Carbon\Carbon;

class TransmittalRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TransmittalModel::create([
            'transmittal_number' => 'TR-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
            'transmittal_date' => Carbon::now()->format('Y-m-d'),
            'prepared_by' => 'Admin User',
            'notes' => 'Initial test transmittal record',
            'total_amount' => 15000.50,
            'unprinted_request_count' => 3,
            'printed_request_count' => 0,
            'is_printed' => false,
            'printed_at' => null,
        ]);

        
        TransmittalModel::factory()->count(10)->create();
    }
}
