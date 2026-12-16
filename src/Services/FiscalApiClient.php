<?php 
declare(strict_types=1);
namespace Fiscalapi\Services;

use Fiscalapi\Http\FiscalApiHttpClientInterface;
use Fiscalapi\Http\FiscalApiSettings;

class FiscalApiClient implements FiscalApiClientInterface
{
    private FiscalApiHttpClientInterface $httpClient;
    private ?ProductServiceInterface $productService = null;
    private ?PersonServiceInterface $personService = null;
    private ?ApiKeyServiceInterface $apiKeyService = null;
    private ?CatalogServiceInterface $catalogService = null;
    private ?TaxFileServiceInterface $taxFileService = null;
    private ?DownloadCatalogServiceInterface $downloadCatalogService = null;
    private ?DownloadRuleServiceInterface $downloadRuleService = null;
    private ?DownloadRequestServiceInterface $downloadRequestService = null;
    private ?InvoiceServiceInterface $invoiceService = null;
    private ?StampServiceInterface $stampService = null;
    private ?SatValidationServiceInterface $satValidationService = null;
    private ?ManifestServiceInterface $manifestService = null;
    private ?TicketServiceInterface $ticketService = null;
    private ?MeServiceInterface $meService = null;
    private ?ReportRuleServiceInterface $reportRuleService = null;
    private ?ReportServiceInterface $reportService = null;



    /**
     * Constructor del cliente principal de FiscalAPI.
     *
     * @param FiscalApiSettings $settings Configuración del cliente HTTP.
     */
    public function __construct(FiscalApiSettings $settings)
    {
        // Utiliza la fábrica para obtener un cliente HTTP
        $this->httpClient = FiscalApiClientFactory::create($settings);
    }

    /**
     * {@inheritdoc}
     */
    public function getProductService(): ProductServiceInterface
    {
        if ($this->productService === null) {
            $this->productService = new ProductService($this->httpClient);
        }

        return $this->productService;
    }

    /**
     * {@inheritdoc}
     */
    public function getPersonService(): PersonServiceInterface
    {
        if ($this->personService === null) {
            $this->personService = new PersonService($this->httpClient);
        }

        return $this->personService;
    }

    /**
     * {@inheritdoc}
     */
    public function getApiKeyService(): ApiKeyServiceInterface
    {
        if ($this->apiKeyService === null) {
            $this->apiKeyService = new ApiKeyService($this->httpClient);
        }

        return $this->apiKeyService;
    }

    /**
     * {@inheritdoc}
     */
    public function getCatalogService(): CatalogServiceInterface
    {
        if ($this->catalogService === null) {
            $this->catalogService = new CatalogService($this->httpClient);
        }

        return $this->catalogService;
    }

    /**
     * {@inheritdoc}
     */
    public function getTaxFileService(): TaxFileServiceInterface
    {
        if ($this->taxFileService === null) {
            $this->taxFileService = new TaxFileService($this->httpClient);
        }

        return $this->taxFileService;
    }

    /**
     * {@inheritdoc}
     */
    public function getInvoiceService(): InvoiceServiceInterface
    {
        if ($this->invoiceService === null) {
            $this->invoiceService = new InvoiceService($this->httpClient);
        }

        return $this->invoiceService;
    }

    /**
     * {@inheritdoc}
     */
    public function getDownloadCatalogService(): DownloadCatalogServiceInterface
    {
        if ($this->downloadCatalogService === null) {
            $this->downloadCatalogService = new DownloadCatalogService($this->httpClient);
        }

        return $this->downloadCatalogService;
    }

    /**
     * @inheritDoc
     */
    public function getDownloadRuleService(): DownloadRuleServiceInterface
    {
        if ($this->downloadRuleService === null) {
            $this->downloadRuleService = new DownloadRuleService($this->httpClient);
        }
        return $this->downloadRuleService;
    }

    /**
     * @inheritDoc
     */
    public function getDownloadRequestService(): DownloadRequestServiceInterface
    {
        if ($this->downloadRequestService === null) {
            $this->downloadRequestService = new DownloadRequestService($this->httpClient);
        }
        return $this->downloadRequestService;
    }

    /**
     * {@inheritdoc}
     */
    public function getStampService(): StampServiceInterface
    {
        if ($this->stampService === null) {
            $this->stampService = new StampService($this->httpClient);
        }

        return $this->stampService;
    }

    /**
     * {@inheritdoc}
     */
    public function getSatValidationService(): SatValidationServiceInterface
    {
        if ($this->satValidationService === null) {
            $this->satValidationService = new SatValidationService($this->httpClient);
        }

        return $this->satValidationService;
    }

    /**
     * {@inheritdoc}
     */
    public function getTicketService(): TicketServiceInterface
    {
        if ($this->ticketService === null) {
            $this->ticketService = new TicketService($this->httpClient);
        }

        return $this->ticketService;
    }

    /**
     * {@inheritdoc}
     */
    public function getManifestService(): ManifestServiceInterface
    {
        if ($this->manifestService === null) {
            $this->manifestService = new ManifestService($this->httpClient);
        }

        return $this->manifestService;
    }

    /**
     * {@inheritdoc}
     */
    public function getMeService(): MeServiceInterface
    {
        if ($this->meService === null) {
            $this->meService = new MeService($this->httpClient);
        }

        return $this->meService;
    }

    /**
     * {@inheritdoc}
     */
    public function getReportRuleService(): ReportRuleServiceInterface
    {
        if ($this->reportRuleService === null) {
            $this->reportRuleService = new ReportRuleService($this->httpClient);
        }

        return $this->reportRuleService;
    }

    /**
     * {@inheritdoc}
     */
    public function getReportService(): ReportServiceInterface
    {
        if ($this->reportService === null) {
            $this->reportService = new ReportService($this->httpClient);
        }

        return $this->reportService;
    }

    /**
     * {@inheritdoc}
     */
    public function getHttpClient(): FiscalApiHttpClientInterface
    {
        return $this->httpClient;
    }



}