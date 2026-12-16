<?php
declare(strict_types=1);
namespace Fiscalapi\Services;

use Fiscalapi\Http\FiscalApiHttpClientInterface;


interface FiscalApiClientInterface
{
    /**
     * Obtiene el servicio de productos
     *
     * @return ProductServiceInterface
     */
    public function getProductService(): ProductServiceInterface;

    /**
     * Obtiene el servicio de personas
     *
     * @return PersonServiceInterface
     */
    public function getPersonService(): PersonServiceInterface;

    /**
     * Obtiene el servicio de API Keys
     *
     * @return ApiKeyServiceInterface
     */
    public function getApiKeyService(): ApiKeyServiceInterface;

    /**
     * Obtiene el servicio de catálogos
     *
     * @return CatalogServiceInterface
     */
    public function getCatalogService(): CatalogServiceInterface;

    /**
     * Obtiene el servicio de archivos fiscales
     *
     * @return TaxFileServiceInterface
     */
    public function getTaxFileService(): TaxFileServiceInterface;

    /**
     * Obtiene el servicio de facturas
     * 
     * @return InvoiceServiceInterface
     */
    public function getInvoiceService(): InvoiceServiceInterface;



    /**
     * Obtiene el servicio de catalogos de descarga masiva.
     *
     * @return DownloadCatalogServiceInterface
     */
    public function getDownloadCatalogService(): DownloadCatalogServiceInterface;


    /**
     * Obtiene el servicio de reglas de descarga masiva.
     *
     * @return DownloadRuleServiceInterface
     */
    public function getDownloadRuleService(): DownloadRuleServiceInterface;

    /**
     * Obtiene el servicio de solicitudes de descarga masiva.
     *
     * @return DownloadRequestServiceInterface
     */
    public function getDownloadRequestService(): DownloadRequestServiceInterface;

    /**
     * Obtiene el servicio de timbres.
     *
     * @return StampServiceInterface
     */
    public function getStampService(): StampServiceInterface;

    /**
     * Obtiene el servicio de validaciones SAT.
     *
     * @return SatValidationServiceInterface
     */
    public function getSatValidationService(): SatValidationServiceInterface;

    /**
     * Obtiene el servicio de tickets de Auto CFDI.
     *
     * @return TicketServiceInterface
     */
    public function getTicketService(): TicketServiceInterface;

    /**
     * Obtiene el servicio de manifiestos.
     *
     * @return ManifestServiceInterface
     */
    public function getManifestService(): ManifestServiceInterface;

    /**
     * Obtiene el servicio de la persona de la credencial (GET /api/v4/me).
     *
     * @return MeServiceInterface
     */
    public function getMeService(): MeServiceInterface;

    /**
     * Obtiene el servicio de reglas de reporte (logo y colores del PDF de los CFDI).
     *
     * @return ReportRuleServiceInterface
     */
    public function getReportRuleService(): ReportRuleServiceInterface;

    /**
     * Obtiene el servicio de reportes disponibles para las reglas de reporte.
     *
     * @return ReportServiceInterface
     */
    public function getReportService(): ReportServiceInterface;

    /**
     * Obtiene el cliente HTTP subyacente.
     *
     * @return FiscalApiHttpClientInterface
     */
    public function getHttpClient(): FiscalApiHttpClientInterface;
}