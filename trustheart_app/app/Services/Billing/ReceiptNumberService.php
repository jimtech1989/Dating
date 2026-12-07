<?php

namespace App\Services\Billing;

use App\Models\InvoiceCounter;
use App\Models\Purchase;
use Illuminate\Support\Facades\DB;

/**
 * Sequential receipt numbering per calendar year (F-PAY2-031):
 * "LC-2026-000123". Atomic under concurrency via a row lock.
 */
class ReceiptNumberService
{
    public function next(): string
    {
        $year = (int) now()->year;

        return DB::transaction(function () use ($year) {
            $counter = InvoiceCounter::query()
                ->where('year', $year)
                ->lockForUpdate()
                ->first();

            if ($counter === null) {
                $counter = InvoiceCounter::query()->create(['year' => $year, 'last_number' => 0]);
            }

            $counter->increment('last_number');

            return sprintf('LC-%d-%06d', $year, $counter->last_number);
        });
    }

    /** Stamp (idempotent) and return the receipt number for a purchase. */
    public function stamp(Purchase $purchase): string
    {
        if (filled($purchase->receipt_number)) {
            return $purchase->receipt_number;
        }

        $number = $this->next();
        $purchase->forceFill(['receipt_number' => $number])->save();

        return $number;
    }
}
