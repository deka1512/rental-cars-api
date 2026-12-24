<?php
namespace App\Enums;
enum VehicleOperationalStatus:string{case AVAILABLE='available';case RENTED='rented';case MAINTENANCE='maintenance';case UNAVAILABLE='unavailable';}