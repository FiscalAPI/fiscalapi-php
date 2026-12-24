<?php
declare(strict_types=1);

namespace Fiscalapi\Models;

/**
 * Tipos de evento de webhook, como llegan en WebhookEvent::getType(). Los de un cambio de estado nombran el estado al que
 * llegó el recurso. Son una ayuda para comparar: el catálogo puede crecer y un tipo desconocido llega tal cual, como texto,
 * y se ignora. Los usage_order.* y billing_scheme.* son de selección explícita: un webhook con '*' no los recibe; hay que
 * listarlos en sus eventos.
 */
final class WebhookEventTypes
{
    /** La factura pasó de vigente a cancelación en proceso ('V' → 'C'). */
    public const INVOICE_CANCELLATION_REQUESTED = 'invoice.cancellation_requested';

    /** La cancelación en proceso terminó y la factura quedó cancelada ('C' → 'X'). */
    public const INVOICE_CANCELED = 'invoice.canceled';

    /** La cancelación en proceso se rechazó y la factura volvió a vigente ('C' → 'V'). */
    public const INVOICE_CANCELLATION_REJECTED = 'invoice.cancellation_rejected';

    /** Fiscalapi confirmó el timbrado de una factura cuya respuesta pudo no llegar; la factura está vigente (→ 'V'). */
    public const INVOICE_RECOVERED = 'invoice.recovered';

    /** La solicitud de descarga masiva terminó con éxito (→ '3'). */
    public const DOWNLOAD_REQUEST_COMPLETED = 'download_request.completed';

    /**
     * La solicitud de descarga masiva se abandonó (→ '-1'). No implica un error: el motivo está en la solicitud
     * (getDownloadRequestService()->get()).
     */
    public const DOWNLOAD_REQUEST_ABANDONED = 'download_request.abandoned';

    /** La regla de descarga masiva quedó suspendida ('2' → '4'). */
    public const DOWNLOAD_RULE_SUSPENDED = 'download_rule.suspended';

    /**
     * Prueba de un webhook: no se suscribe; llega solo al pulsar "Enviar prueba" (POST /api/v4/webhooks/{id}/test), y
     * solo a ese webhook. Su relatedObject es el webhook mismo (type 'webhook', url '/api/v4/webhooks/{id}'), sin persona
     * ni estados.
     */
    public const WEBHOOK_TEST = 'webhook.test';

    /** El saldo de un tipo de crédito bajó al nivel 'low'; el tipo está en getCreditType(). */
    public const CREDIT_BALANCE_LOW = 'credit_balance.low';

    /** El saldo de un tipo de crédito llegó al nivel 'critical'; el tipo está en getCreditType(). */
    public const CREDIT_BALANCE_CRITICAL = 'credit_balance.critical';

    /** El saldo de un tipo de crédito se agotó ('depleted'); el tipo está en getCreditType(). */
    public const CREDIT_BALANCE_DEPLETED = 'credit_balance.depleted';

    /**
     * La orden de pago por uso quedó abierta ('open'): nació con cargo o una reversa de su pago la reabrió. El recurso es
     * la orden ('usage_order'). De selección explícita.
     */
    public const USAGE_ORDER_OPEN = 'usage_order.open';

    /** La orden de pago por uso se pagó ('paid'); getReason() dice la vía: 'automaticCharge' o 'checkout'. De selección explícita. */
    public const USAGE_ORDER_PAID = 'usage_order.paid';

    /** FiscalAPI condonó la orden de pago por uso ('waived'). De selección explícita. */
    public const USAGE_ORDER_WAIVED = 'usage_order.waived';

    /** Una disputa perdida dejó la orden de pago por uso sin pagar ('uncollectible'). De selección explícita. */
    public const USAGE_ORDER_UNCOLLECTIBLE = 'usage_order.uncollectible';

    /**
     * El tenant pasó al esquema de pago por uso ('PayAsYouGo'); getReason() es 'accepted' o 'restored'. El recurso es el
     * owner del tenant ('person'). De selección explícita.
     */
    public const BILLING_SCHEME_PAY_AS_YOU_GO = 'billing_scheme.pay_as_you_go';

    /**
     * El tenant pasó a prepago ('Prepaid'); getReason() es 'overdue', 'uncollectible' o 'ended'. El recurso es el owner del
     * tenant ('person'). De selección explícita.
     */
    public const BILLING_SCHEME_PREPAID = 'billing_scheme.prepaid';

    /**
     * Contenedor de constantes: no se instancia.
     */
    private function __construct()
    {
    }
}
