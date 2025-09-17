<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class InquiryInvoice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:inquiry-invoice {--nim=}';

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

        $client_id = config('services.bni.client_id');

        $data = [
            'type' => 'inquirybilling',
            'client_id' => $client_id,
            'trx_id' => $nim,
        ];

        $response = Http::bni($data);
        // success
        if ($response->status() === 200) {
            $this->info('Invoice inquiry successfully');
            $this->info($response->body());
        } else {
            $this->error('Invoice inquiry failed');
        }
    }
}
