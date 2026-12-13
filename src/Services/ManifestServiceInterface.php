<?php
declare(strict_types=1);

namespace Fiscalapi\Services;

use Fiscalapi\Http\FiscalApiHttpResponseInterface;
use InvalidArgumentException;

/**
 * Interfaz para el servicio de manifiestos.
 *
 * Expone la firma de la carta manifiesto del contribuyente con su e.firma (FIEL).
 */
interface ManifestServiceInterface
{
    /**
     * Firma la carta manifiesto del contribuyente.
     *
     * Requiere los archivos de la e.firma (FIEL), no los del CSD de timbrado. El RFC del
     * certificado debe corresponder a una persona registrada en el tenant; si no existe,
     * la API responde 404.
     *
     * Claves del arreglo de solicitud:
     * - 'base64Cer' (string, obligatorio): certificado .cer de la FIEL en base64. Máximo 24576 caracteres.
     * - 'base64Key' (string, obligatorio): llave privada .key de la FIEL en base64. Máximo 24576 caracteres.
     * - 'password' (string, obligatorio): contraseña de la llave privada. Máximo 256 caracteres.
     *
     * Devuelve en 'data' el PDF de la carta manifiesto ya firmada.
     *
     * Con $idempotencyKey (de 1 a 64 caracteres ASCII visibles, sin espacios) se envía el header Idempotency-Key:
     * repetir la misma llave de idempotencia con el mismo cuerpo, dentro de 24 h, devuelve la respuesta original
     * (status, cuerpo y traceIdentifier, con el header Idempotent-Replayed: true) sin firmar otra vez, también si fue
     * un 404, un 409 o un 502; para reenviar después de un error, usa una llave nueva. Con otro cuerpo responde 422, y
     * con la original aún en proceso, 409 con Retry-After. Sin ella, el header no se envía.
     *
     * @param array{
     *     base64Cer: string,
     *     base64Key: string,
     *     password: string
     * } $data Datos de la solicitud de firma
     * @param string|null $idempotencyKey Llave de idempotencia (idempotency key), valor del header Idempotency-Key, o null
     *                                    para no enviarlo
     * @return FiscalApiHttpResponseInterface Respuesta cuya clave 'data' contiene
     *     array{base64File: string, fileName: string, fileExtension: string}, donde 'base64File'
     *     es el PDF firmado en base64, 'fileName' es '<RFC>.pdf' y 'fileExtension' es '.pdf'.
     * @throws InvalidArgumentException Si falta 'base64Cer', 'base64Key' o 'password', o si vienen vacíos.
     */
    public function sign(array $data, ?string $idempotencyKey = null): FiscalApiHttpResponseInterface;
}
