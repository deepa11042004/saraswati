<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RefreshDoctorSlots extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:refresh-doctor-slots';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refresh/Generate time slots for all doctor schedules for the next 14 days';

    /**
     * Execute the console command.
     */
    public function handle(\Modules\Core\Services\SlotGenerationService $slotService)
    {
        $this->info('Refreshing doctor slots...');
        $slotService->refreshAll();
        $this->info('Doctor slots refreshed successfully.');
    }
}
