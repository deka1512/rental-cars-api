<?php
namespace App\Domain\Bookings\Services;
use App\Models\{CompanySetting,Reservation};
class BookingConfirmationPolicy
{
 public function allowsAutomaticConfirmation(Reservation $reservation):bool
 {
  if($reservation->booking_source!=='website')return false;
  $settings=CompanySetting::query()->first();$preferences=$settings?->preferences??[];
  if(($preferences['booking_mode']??'hybrid')!=='hybrid'||!($preferences['auto_confirm_public_bookings']??false))return false;
  return filled($reservation->customer?->identity_type)&&filled($reservation->customer?->identity_number);
 }
}
