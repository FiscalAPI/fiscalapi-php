<?php
declare(strict_types=1);

namespace Fiscalapi\Tests;

use Fiscalapi\Http\FiscalApiSettings;
use Fiscalapi\Services\FiscalApiClient;
use Fiscalapi\Services\ReportRuleService;
use Fiscalapi\Services\ReportRuleServiceInterface;
use Fiscalapi\Services\ReportService;
use Fiscalapi\Services\ReportServiceInterface;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * Reglas de reporte (/api/v4/reportrules) y reportes (/api/v4/reports): rutas, cuerpos y respuestas del contrato del back.
 */
final class ReportRuleServiceTest extends TestCase
{
    private FakeFiscalApiHttpClient $api;

    protected function setUp(): void
    {
        $this->api = new FakeFiscalApiHttpClient();
    }

    public function testTheClientExposesTheReportServices(): void
    {
        $client = new FiscalApiClient(new FiscalApiSettings('https://sdk-tests.fiscalapi.invalid', 'sk_test_sdk', 'tenant-sdk'));

        self::assertInstanceOf(ReportRuleServiceInterface::class, $client->getReportRuleService());
        self::assertSame($client->getReportRuleService(), $client->getReportRuleService());
        self::assertInstanceOf(ReportServiceInterface::class, $client->getReportService());
        self::assertSame($client->getReportService(), $client->getReportService());
    }

    public function testListCallsTheCollectionWithoutPagination(): void
    {
        $this->api->respondWith(FakeFiscalApiHttpClient::readFixture('report-rules.json'));

        $response = (new ReportRuleService($this->api))->list();

        $requests = $this->api->getRequests();
        self::assertSame('GET', $requests[0]['method']);
        self::assertSame('/reportrules', $requests[0]['uri']);
        self::assertSame([], $requests[0]['options']);

        $rule = $response->getJson()['data'][0];
        self::assertSame('EKU9003173C9', $rule['tin']);
        self::assertSame('#E01B84', $rule['bandColor']);
        self::assertSame('SYS-REPORT-0005', $rule['transportationReportId']);
    }

    public function testGetByIdCallsTheResourceWithoutDetails(): void
    {
        $this->api->respondWith(FakeFiscalApiHttpClient::readFixture('report-rule.json'));

        $response = (new ReportRuleService($this->api))->getById('38b64b6d-1066-4db6-a08e-1e268cbf49c1');

        $requests = $this->api->getRequests();
        self::assertSame('GET', $requests[0]['method']);
        self::assertSame('/reportrules/38b64b6d-1066-4db6-a08e-1e268cbf49c1', $requests[0]['uri']);
        self::assertSame([], $requests[0]['options']);
        self::assertNull($response->getJson()['data']['tin']);
    }

    public function testCreatePostsTheRequestAndReturnsTheId(): void
    {
        $this->api->respondWith('{"data":"38b64b6d-1066-4db6-a08e-1e268cbf49c1","succeeded":true,"message":"","details":"","httpStatusCode":200}');
        $request = ['tin' => 'EKU9003173C9', 'base64Logo' => 'iVBORw0KGgo=', 'bandColor' => '#E01B84', 'fontColor' => '#FFFFFF'];

        $response = (new ReportRuleService($this->api))->create($request);

        $requests = $this->api->getRequests();
        self::assertSame('POST', $requests[0]['method']);
        self::assertSame('/reportrules', $requests[0]['uri']);
        self::assertSame(['data' => $request], $requests[0]['options']);
        self::assertSame('38b64b6d-1066-4db6-a08e-1e268cbf49c1', $response->getJson()['data']);
    }

    public function testUpdatePutsTheRouteIdIntoTheBody(): void
    {
        $this->api->respondWith('{"data":true,"succeeded":true,"message":"","details":"","httpStatusCode":200}');
        $request = ['base64Logo' => 'iVBORw0KGgo=', 'bandColor' => '#1A2B3C', 'fontColor' => '#FFFFFF'];

        $response = (new ReportRuleService($this->api))->update('38b64b6d-1066-4db6-a08e-1e268cbf49c1', $request);

        $requests = $this->api->getRequests();
        self::assertSame('PUT', $requests[0]['method']);
        self::assertSame('/reportrules/38b64b6d-1066-4db6-a08e-1e268cbf49c1', $requests[0]['uri']);
        self::assertSame(
            ['data' => $request + ['id' => '38b64b6d-1066-4db6-a08e-1e268cbf49c1']],
            $requests[0]['options']
        );
        self::assertTrue($response->getJson()['data']);
    }

    public function testUpdateOverridesAnIdInTheRequestWithTheRouteId(): void
    {
        $this->api->respondWith('{"data":true,"succeeded":true,"message":"","details":"","httpStatusCode":200}');

        (new ReportRuleService($this->api))->update('route-id', ['id' => 'other-id', 'bandColor' => '#1A2B3C']);

        self::assertSame('route-id', $this->api->getRequests()[0]['options']['data']['id']);
    }

    public function testDeleteCallsTheResourceAndReturnsTrue(): void
    {
        $this->api->respondWith('{"data":true,"succeeded":true,"message":"","details":"","httpStatusCode":200}');

        $response = (new ReportRuleService($this->api))->delete('a/b');

        $requests = $this->api->getRequests();
        self::assertSame('DELETE', $requests[0]['method']);
        self::assertSame('/reportrules/a%2Fb', $requests[0]['uri']);
        self::assertTrue($response->getJson()['data']);
    }

    public function missingIds(): array
    {
        return ['vacío' => [''], 'espacios' => [' ']];
    }

    /**
     * @dataProvider missingIds
     */
    public function testEveryCallByIdRejectsAMissingIdWithoutCallingTheApi(string $id): void
    {
        $service = new ReportRuleService($this->api);
        $calls = [
            fn () => $service->getById($id),
            fn () => $service->update($id, ['bandColor' => '#1A2B3C']),
            fn () => $service->delete($id),
        ];

        foreach ($calls as $call) {
            try {
                $call();
                self::fail('Se aceptó un id vacío sin lanzar excepción.');
            } catch (InvalidArgumentException $exception) {
                self::assertSame('Se requiere el id de la regla de reporte', $exception->getMessage());
            }
        }
        self::assertSame([], $this->api->getRequests());
    }

    public function testReportListCallsReportsWithoutPagination(): void
    {
        $this->api->respondWith(FakeFiscalApiHttpClient::readFixture('reports.json'));

        $response = (new ReportService($this->api))->list();

        $requests = $this->api->getRequests();
        self::assertSame('GET', $requests[0]['method']);
        self::assertSame('/reports', $requests[0]['uri']);
        self::assertSame([], $requests[0]['options']);

        $reports = $response->getJson()['data'];
        self::assertSame('SYS-REPORT-0001', $reports[0]['id']);
        self::assertSame('System', $reports[0]['category']);
        self::assertSame('Custom', $reports[1]['category']);
    }
}
