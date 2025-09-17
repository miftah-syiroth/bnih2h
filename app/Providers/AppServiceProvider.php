<?php

namespace App\Providers;

use App\Services\BniEnc;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Http::macro('bni', function (array $data = []) {
            $prefix     = config('services.bni.prefix');
            $clientId   = config('services.bni.client_id');
            $secretKey  = config('services.bni.secret_key');
            $apiUrl     = rtrim(config('services.bni.api_url'), '/');
        
            $hashdata = BniEnc::encrypt($data, $clientId, $secretKey);

            $payload = [
                'prefix' => $prefix,
                'client_id' => $clientId,
                'data'      => $hashdata,
            ];
        
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post($apiUrl, $payload);

            // ambil response body data
            $json_data = $response->json();
            $data = $json_data['data'];

            DB::table('webhook_logs')->insert([
                'url' => config('services.bni.api_url'),
                'payload'        => json_encode([
                    'prefix'     => $prefix,
                    'client_id'  => $clientId,
                    'data'       => $data, // sebelum di-encrypt
                ]),
                'request_body' => json_encode($payload),
                'response_header' => json_encode($response->headers()),
                'response_body' => json_encode($response->json()),
                'status' => $response->status(),
            ]);

            return $response;
        });
    }
}
