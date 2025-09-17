<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CreateInvoice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // nim harus 8 digit angka
    protected $signature = 'app:create-invoice {--nim=}';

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
        $nim = $this->option('nim');
        // harus angkat dan 8 digit angka
        if (!is_numeric($nim) || strlen($nim) !== 8) {
            $this->error('NIM harus 8 digit angka');
            $this->info('Contoh: php artisan app:create-invoice --nim=10000001');
            return;
        }

        $prefix = config('services.bni.prefix');
        $client_id = config('services.bni.client_id');

        $va = $prefix . $client_id . $nim;

        $data = [
            'type' => 'createbilling',
            'client_id' => $client_id,
            'trx_id' => $nim,
            'trx_amount' => '100000',
            'billing_type' => 'c',
            'customer_name' => 'Mr. Syiroth QW',
            'virtual_account' => $va,
            'datetime_expired' => '2025-09-20T16:00:00+07:00', // 20 september 2025
            'description' => 'Payment of ' . $nim,
        ];

        $response = Http::bni($data);
        // success
        if ($response->status() === 200) {
            $this->info('Invoice created successfully');
        } else {
            $this->error('Invoice creation failed');
        }
    }
}
