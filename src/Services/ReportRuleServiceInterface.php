<?php
declare(strict_types=1);

namespace Fiscalapi\Services;

use Fiscalapi\Http\FiscalApiHttpResponseInterface;

/**
 * Interfaz para el servicio de reglas de reporte: el logo y los colores del PDF de los CFDI, por RFC emisor.
 */
interface ReportRuleServiceInterface
{
    /**
     * Lista todas las reglas de reporte del tenant, sin paginar.
     *
     * @return FiscalApiHttpResponseInterface Su `data` es la lista de reglas (ver ReportRule en la documentación).
     */
    public function list(): FiscalApiHttpResponseInterface;

    /**
     * Obtiene una regla de reporte por su id.
     *
     * @param string $id Id de la regla de reporte
     * @return FiscalApiHttpResponseInterface
     */
    public function getById(string $id): FiscalApiHttpResponseInterface;

    /**
     * Crea una regla de reporte. Con `tin`, aplica al emisor con ese RFC; sin `tin`, es la regla general del tenant.
     *
     * @param array $request Campos de la regla: base64Logo, bandColor y fontColor son obligatorios; tin y los ids de reporte son opcionales.
     * @return FiscalApiHttpResponseInterface Su `data` es el id de la regla creada.
     */
    public function create(array $request): FiscalApiHttpResponseInterface;

    /**
     * Reemplaza la regla de reporte: el RFC, el logo, los colores y los cinco ids de reporte.
     *
     * @param string $id Id de la regla de reporte; el cuerpo de la petición lleva el mismo id.
     * @param array $request Mismos campos que create(); base64Logo, bandColor, fontColor y los cinco ids de reporte son obligatorios.
     * @return FiscalApiHttpResponseInterface Su `data` es true si se actualizó.
     */
    public function update(string $id, array $request): FiscalApiHttpResponseInterface;

    /**
     * Elimina una regla de reporte de forma definitiva.
     *
     * @param string $id Id de la regla de reporte
     * @return FiscalApiHttpResponseInterface Su `data` es true si se eliminó.
     */
    public function delete(string $id): FiscalApiHttpResponseInterface;
}
