<?php
declare(strict_types=1);

namespace Fiscalapi\Tests;

use Fiscalapi\Services\InvoiceService;
use PHPUnit\Framework\TestCase;

/**
 * GET /api/v4/invoices/{id}?details=true con los importes que la factura ya guarda: importe de cada concepto, base e
 * importe de cada impuesto, totales de traslados y retenciones (federales y locales) y los impuestos locales. La fixture
 * es la respuesta real del back local, la misma en los SDK de .NET, Node.js, Python y Java. PHP decodifica los decimales
 * con punto como float, así que se comparan con el mismo literal del JSON.
 */
final class InvoiceDetailAmountsTest extends TestCase
{
    private const INVOICE_ID = '6f24aa46-32cc-4a1b-ad07-3e49be8609f8';

    private FakeFiscalApiHttpClient $api;

    /** @var array<string, mixed> */
    private array $invoice;

    protected function setUp(): void
    {
        $this->api = new FakeFiscalApiHttpClient();
        $this->api->respondWith(FakeFiscalApiHttpClient::readFixture('invoice-detail-amounts.json'));

        $json = (new InvoiceService($this->api))->get(self::INVOICE_ID, true)->getJson();
        self::assertTrue($json['succeeded']);
        $this->invoice = $json['data'];
    }

    public function testGetWithDetailsAsksForTheDetails(): void
    {
        $requests = $this->api->getRequests();
        self::assertCount(1, $requests);
        self::assertSame('GET', $requests[0]['method']);
        self::assertSame('/invoices/' . self::INVOICE_ID, $requests[0]['uri']);
        self::assertSame(['query_params' => ['details' => 'true']], $requests[0]['options']);
    }

    public function testTheInvoiceKeepsItsTransferredAndWithheldTotals(): void
    {
        self::assertSame(6893.320000, $this->invoice['totalTransferredTaxes']);
        self::assertSame(822.470000, $this->invoice['totalWithheldTaxes']);
        self::assertSame(6893.320000, $this->invoice['totalFederalTransferredTaxes']);
        self::assertSame(800.470000, $this->invoice['totalFederalWithheldTaxes']);
        self::assertSame(0.00, $this->invoice['totalLocalTransferredTaxes']);
        self::assertSame(22.00, $this->invoice['totalLocalWithheldTaxes']);
    }

    public function testTheInvoiceKeepsItsLocalTaxes(): void
    {
        self::assertSame(
            [
                ['taxName' => 'CEDULAR', 'taxRate' => 3.00, 'taxAmount' => 6.00, 'taxFlagCode' => 'R'],
                ['taxName' => 'ISH', 'taxRate' => 8.00, 'taxAmount' => 16.00, 'taxFlagCode' => 'R'],
            ],
            $this->invoice['localTaxes']
        );
    }

    public function testEachItemKeepsItsAmountAndEachTaxItsBaseAndAmount(): void
    {
        $items = $this->invoice['items'];

        self::assertSame([34083.625000, 2006.800000, 7504.500000], array_column($items, 'amount'));
        self::assertSame(
            [
                ['base' => 33827.775000, 'taxCode' => '002', 'taxTypeCode' => 'Tasa', 'taxRate' => 0.160000, 'taxFlagCode' => 'T', 'amount' => 5412.444000],
            ],
            $items[0]['itemTaxes']
        );
        self::assertSame(
            [
                ['base' => 1750.950000, 'taxCode' => '002', 'taxTypeCode' => 'Tasa', 'taxRate' => 0.160000, 'taxFlagCode' => 'T', 'amount' => 280.152000],
            ],
            $items[1]['itemTaxes']
        );
        self::assertSame(
            [
                ['base' => 7504.500000, 'taxCode' => '002', 'taxTypeCode' => 'Tasa', 'taxRate' => 0.160000, 'taxFlagCode' => 'T', 'amount' => 1200.720000],
                ['base' => 7504.500000, 'taxCode' => '002', 'taxTypeCode' => 'Tasa', 'taxRate' => 0.106666, 'taxFlagCode' => 'R', 'amount' => 800.474997],
            ],
            $items[2]['itemTaxes']
        );
    }

    public function testTheInvoiceKeepsItsTenant(): void
    {
        self::assertSame('3f1c2a7e-5b4d-4e6f-9a8b-0c1d2e3f4a5b', $this->invoice['tenantId']);
    }
}
