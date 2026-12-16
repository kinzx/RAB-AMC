<?php

namespace App\Services;

use App\Models\RabHeaderModel;
use App\Models\RabItemModel;
use Config\Database;

class RabCalculator
{
    /**
     * Hitung overhead, contingency, PPN, dan grand total dari subtotal item.
     *
     * @return array{
     *   subtotal: float,
     *   overhead_amt: float,
     *   contingency_amt: float,
     *   tax_amt: float,
     *   grand_total: float
     * }
     */
    public function calculateTotals(
        float $subtotal,
        float $overheadPct,
        float $contingencyPct,
        float $taxPct
    ): array {
        $subtotal       = round($subtotal, 2);
        $overheadAmt    = round($subtotal * ($overheadPct / 100), 2);
        $contingencyAmt = round($subtotal * ($contingencyPct / 100), 2);
        $dpp            = $subtotal + $overheadAmt + $contingencyAmt;
        $taxAmt         = round($dpp * ($taxPct / 100), 2);
        $grandTotal     = round($dpp + $taxAmt, 2);

        return [
            'subtotal'        => $subtotal,
            'overhead_amt'    => $overheadAmt,
            'contingency_amt' => $contingencyAmt,
            'tax_amt'         => $taxAmt,
            'grand_total'     => $grandTotal,
        ];
    }

    /**
     * Hitung ulang seluruh total rab_headers dari rab_items di database.
     */
    public function recalculate(int $rabHeaderId): array
    {
        $headerModel = new RabHeaderModel();
        $itemModel   = new RabItemModel();

        $header = $headerModel->find($rabHeaderId);
        if (! $header) {
            throw new \RuntimeException('RAB header tidak ditemukan.');
        }

        $row      = $itemModel->selectSum('subtotal')->where('rab_header_id', $rabHeaderId)->first();
        $subtotal = (float) ($row['subtotal'] ?? 0);

        $totals = $this->calculateTotals(
            $subtotal,
            (float) $header['overhead_pct'],
            (float) $header['contingency_pct'],
            (float) $header['tax_pct']
        );

        $db = Database::connect();
        $db->transStart();
        $headerModel->update($rabHeaderId, $totals);
        $db->transComplete();

        return $totals;
    }
}
