<?php

use App\Services\RabCalculator;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class RabCalculatorTest extends CIUnitTestCase
{
    public function testCalculateTotalsComputesOverheadContingencyTaxAndGrandTotal(): void
    {
        $calc   = new RabCalculator();
        $result = $calc->calculateTotals(1000000.0, 10.0, 5.0, 11.0);

        $this->assertSame(1000000.0, $result['subtotal']);
        $this->assertSame(100000.0, $result['overhead_amt']);
        $this->assertSame(50000.0, $result['contingency_amt']);
        // DPP = 1,000,000 + 100,000 + 50,000 = 1,150,000; 11% = 126,500
        $this->assertSame(126500.0, $result['tax_amt']);
        $this->assertSame(1276500.0, $result['grand_total']);
    }
}
