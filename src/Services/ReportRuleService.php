<?php
declare(strict_types=1);

namespace Fiscalapi\Services;

use Fiscalapi\Http\FiscalApiHttpClientInterface;
use Fiscalapi\Http\FiscalApiHttpResponseInterface;
use InvalidArgumentException;

/**
 * Implementación del servicio de reglas de reporte.
 */
class ReportRuleService implements ReportRuleServiceInterface
{
    private const RESOURCE_PATH = '/reportrules';

    private FiscalApiHttpClientInterface $httpClient;

    /**
     * Constructor del servicio de reglas de reporte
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

    /**
     * {@inheritdoc}
     */
    public function getById(string $id): FiscalApiHttpResponseInterface
    {
        $this->validateId($id);

        return $this->httpClient->get($this->resourceUrl($id));
    }

    /**
     * {@inheritdoc}
     */
    public function create(array $request): FiscalApiHttpResponseInterface
    {
        return $this->httpClient->post(self::RESOURCE_PATH, ['data' => $request]);
    }

    /**
     * {@inheritdoc}
     */
    public function update(string $id, array $request): FiscalApiHttpResponseInterface
    {
        $this->validateId($id);

        // El back exige que el id del cuerpo sea el de la ruta; se toma de la ruta para que no pueda diferir.
        return $this->httpClient->put($this->resourceUrl($id), ['data' => array_merge($request, ['id' => $id])]);
    }

    /**
     * {@inheritdoc}
     */
    public function delete(string $id): FiscalApiHttpResponseInterface
    {
        $this->validateId($id);

        return $this->httpClient->delete($this->resourceUrl($id));
    }

    /**
     * Sin id, la ruta sería la de la colección (GET, PUT o DELETE): se rechaza antes de llamar al API.
     *
     * @param string $id Id de la regla de reporte
     * @throws InvalidArgumentException
     */
    private function validateId(string $id): void
    {
        if (trim($id) === '') {
            throw new InvalidArgumentException('Se requiere el id de la regla de reporte');
        }
    }

    private function resourceUrl(string $id): string
    {
        return self::RESOURCE_PATH . '/' . rawurlencode($id);
    }
}
