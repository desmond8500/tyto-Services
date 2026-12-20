<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('tyto:devis', function () {
    $rows = DB::table('demandes_devis')->latest('id')->limit(20)->get();
    $this->line(json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
})->purpose('Afficher les 20 dernières demandes de devis');
