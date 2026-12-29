<?php

namespace App\Repositories;

use App\Models\Sale;

class SaleRepository
{
    public function findByInvoice(string $invoice): ?Sale
    {
        return Sale::query()->with(['items.medicine', 'items.batch', 'user', 'branch'])
            ->where('invoice_no', $invoice)->first();
    }
}
