<?php

use Illuminate\Support\Facades\Route;
use Typesense\Client;

Route::get('/', function () {

    $client = new Client([
        'api_key' => config('services.typesense.api_key'),

        'nodes' => [
            [

                'host' => config('services.typesense.host'),
                'port' => config('services.typesense.port'),
                'protocol' => config('services.typesense.protocol'),

            ]
        ],
        'connection_timeout_seconds' => 2
    ]);
    dd($client);
});
