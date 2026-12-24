<?php
namespace App\Enums;
enum ReservationStatus:string{case REQUEST_RECEIVED='request_received';case QUOTED='quoted';case AWAITING_DEPOSIT='awaiting_deposit';case CONFIRMED='confirmed';case IN_PROGRESS='in_progress';case COMPLETED='completed';case OVERDUE='overdue';case CANCELLED='cancelled';case REJECTED='rejected';}