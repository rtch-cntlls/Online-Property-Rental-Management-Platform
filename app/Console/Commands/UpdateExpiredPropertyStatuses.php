<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservation;
use Carbon\Carbon;

class UpdateExpiredPropertyStatuses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-expired-property-statuses';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredReservations = Reservation::where('status', 'confirmed')
            ->where('check_out', '<', Carbon::today())
            ->get();

        foreach ($expiredReservations as $reservation) {
            $reservation->update(['status' => 'completed']);

            if ($reservation->property && $reservation->property->status === 'occupied') {
                $reservation->property->update(['status' => 'available']);
            }
        }

        $this->info('Expired property statuses successfully updated to available.');
    }
}
