<?php

namespace App\Jobs;

use App\Mail\AdminNewBookingEmail;
use App\Mail\BookingEmail;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected Booking $booking;

    /**
     * Create a new job instance.
     */
    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $booking = $this->booking;

        // Send email to room's pic for new booking
        if ($this->booking->status == 'pending') {
            User::where('is_admin', true)->whereJsonContains('assigned_rooms', (string) $this->booking->room_id)->each(function (User $admin) use ($booking) {
                Log::info('Sending email to PIC ' . $admin->email . ' for booking id #' . $booking->id);
                Mail::to($admin->email)->send(new AdminNewBookingEmail($booking));
            });
        }

        Log::info('Sending email applicant ' . $booking->user->email . ' for booking id #' . $booking->id);
        Mail::to($booking->user->email)->send(new BookingEmail($booking));
    }
}
