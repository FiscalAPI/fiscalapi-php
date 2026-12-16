<?php
declare(strict_types=1);

namespace Fiscalapi\Services;

use Fiscalapi\Http\FiscalApiHttpResponseInterface;

/**
 * Interfaz para el servicio de reportes: los reportes que puede usar una regla de reporte en sus campos *ReportId.
 */
interface ReportServiceInterface
{
    /**
     * Lista los reportes que puede usar una regla de reporte en sus campos *ReportId: primero los del sistema y
     * después los personalizados del tenant. Sin paginar.
     *
     * @return FiscalApiHttpResponseInterface Su `data` es la lista de reportes (id, description y category).
     */
    public function list(): FiscalApiHttpResponseInterface;
}
