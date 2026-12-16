<?php
declare(strict_types=1);

namespace Fiscalapi\Services;

use Fiscalapi\Http\FiscalApiHttpClientInterface;
use Fiscalapi\Http\FiscalApiHttpResponseInterface;

/**
 * Implementación del servicio de reportes (solo lectura).
 */
class ReportService implements ReportServiceInterface
{
    private const RESOURCE_PATH = '/reports';

    private FiscalApiHttpClientInterface $httpClient;

    /**
     * Constructor del servicio de reportes
     *
     * @param FiscalApiHttpClientInterface $httpClient Cliente HTTP
     */
    public function __construct(FiscalApiHttpClientInterface $httpClient)
    {
        $this->httpClient = $httpClient;
    }

    /**
     * {@inheritdoc}
     */
    public function list(): FiscalApiHttpResponseInterface
    {
        return $this->httpClient->get(self::RESOURCE_PATH);
    }
}
