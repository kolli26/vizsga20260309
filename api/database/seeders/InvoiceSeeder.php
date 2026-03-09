<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\InvoiceDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Invoice::create(['number' => 'SZLA‑001/2026']);
        Invoice::create(['number' => 'SZLA‑002/2026']);
        Invoice::create(['number' => 'SZLA‑003/2026']);
        
        $this->importCsv();
    }

    private function importCsv() {
        $csvFile = fopen(base_path('database/seeders/invoice_details.csv'), 'r');
        while (($data = fgetcsv($csvFile, 2000, ';')) !== false) {
            InvoiceDetail::create([
                'invoice_id' => $data['1'],
                'product_name' => $data['2'],
                'unit_price' => $data['3'],
                'quantity' => $data['4'],
                'line_total' => $data['5']
            ]);
        }
        fclose($csvFile);
    }
}
