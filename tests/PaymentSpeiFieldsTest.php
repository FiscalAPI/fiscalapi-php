<?php
declare(strict_types=1);

namespace Fiscalapi\Tests;

use Fiscalapi\Services\InvoiceService;
use PHPUnit\Framework\TestCase;

/**
 * Datos del comprobante SPEI y tipo de cambio en 'complement.payment': create() los envía tal cual cuando van en los
 * datos y no los agrega cuando faltan. Los mismos escenarios viven en los SDK de .NET, Node.js, Python y Java.
 */
final class PaymentSpeiFieldsTest extends TestCase
{
    private const SPEI_DATA = [
        'paymentTypeCode' => '01',
        'base64PaymentCertificate' => 'Y2VydGlmaWNhZG8=',
        'paymentOriginalString' => '||1|28122026|28122026|',
        'signatureValue' => 'c2VsbG8=',
    ];

    private const PAYMENT = [
        'paymentDate' => '2026-12-28T10:00:00',
        'paymentFormCode' => '03',
        'currencyCode' => 'MXN',
        'amount' => '100.00',
        'paidInvoices' => [],
    ];

    /**
     * @param array<string, mixed> $payment
     * @return array<string, mixed>
     */
    private static function sentPayment(array $payment): array
    {
        $api = new FakeFiscalApiHttpClient();
        $api->respondWith('{"data":{},"succeeded":true,"message":"","details":"","httpStatusCode":200}');

        (new InvoiceService($api))->create(['typeCode' => 'P', 'complement' => ['payment' => $payment]]);

        return $api->getRequests()[0]['options']['data']['complement']['payment'];
    }

    public function testSpeiFieldsAreSentAsIs(): void
    {
        self::assertSame(self::PAYMENT + self::SPEI_DATA, self::sentPayment(self::PAYMENT + self::SPEI_DATA));
    }

    public function testMissingOptionalFieldsAreNotAdded(): void
    {
        self::assertSame(self::PAYMENT, self::sentPayment(self::PAYMENT));
    }
}
