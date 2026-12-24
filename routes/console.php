<?php
use Illuminate\Support\Facades\Artisan; Artisan::command('about:rental',function(){ $this->info('Rental Cars API v1');})->purpose('Informations du projet');