<?php

declare(strict_types=1);

namespace HiTechCloud\Reseller\Group;

use HiTechCloud\Reseller\Action;
use HiTechCloud\Reseller\ActionResult;
use HiTechCloud\Reseller\ApiClient;
use HiTechCloud\Reseller\ServiceGroup;
use HiTechCloud\Reseller\ServiceMethods;

/**
 * SSL certificates, ordered with POST /certificate/order (not the product cart). Validation and
 * download routes depend on the issuing platform (WebNIC SSL v1/v3, DaouSign v1/v2); the group
 * finds the family from the routes the service lists.
 */
final class SslGroup extends ServiceGroup
{
    public const FAMILIES = ['webnic_ssl_v3', 'webnic_ssl', 'daousign_ssl_v2', 'daousign_ssl'];

    public function slug(): string
    {
        return 'ssl';
    }

    public function title(): array
    {
        return self::t('Chứng chỉ SSL', 'SSL certificates');
    }

    public function categoryKeywords(): array
    {
        return ['ssl', 'certificate', 'chứng chỉ'];
    }

    public function orderKind(): string
    {
        return 'certificate';
    }

    public static function family(ServiceMethods $m): ?string
    {
        foreach (self::FAMILIES as $f) {
            if ($m->has('GET', '/service/@id/' . $f . '/status')) {
                return $f;
            }
        }

        return null;
    }

    public function actions(): array
    {
        $statusRoutes = array_map(static fn (string $f): array => ['GET /service/@id/' . $f . '/status'], self::FAMILIES);
        $certRoutes = array_map(static fn (string $f): array => ['GET /service/@id/' . $f . '/certificate'], self::FAMILIES);

        return [
            new Action('refresh_status', self::t('Cập nhật trạng thái', 'Refresh status'), $statusRoutes,
                static function (ApiClient $api, int $id, array $in, ServiceMethods $m): ActionResult {
                    $res = $api->get('/service/' . $id . '/' . self::family($m) . '/status');

                    return ActionResult::ok('status refreshed', ['status' => $res]);
                }),
            new Action('download', self::t('Tải chứng chỉ', 'Download certificate'), array_merge($certRoutes, [['GET /certificate/@id/crt']]),
                static function (ApiClient $api, int $id, array $in, ServiceMethods $m): ActionResult {
                    $family = self::family($m);
                    $res = $family !== null && $m->has('GET', '/service/@id/' . $family . '/certificate')
                        ? $api->get('/service/' . $id . '/' . $family . '/certificate')
                        : $api->get('/certificate/' . $id . '/crt');
                    $pem = self::findPem($res);

                    return $pem !== null
                        ? ActionResult::ok('certificate', ['certificate' => $pem])
                        : ActionResult::fail('the certificate is not issued yet');
                }),
            new Action('change_dcv', self::t('Đổi cách xác thực tên miền', 'Change domain validation method'), [['POST /service/@id/webnic_ssl/change-dcv-method']],
                static function (ApiClient $api, int $id, array $in): ActionResult {
                    $api->post('/service/' . $id . '/webnic_ssl/change-dcv-method', array_filter(['method' => (string) $in['method'], 'email' => (string) ($in['email'] ?? '')]));

                    return ActionResult::ok('validation method changed');
                }, true, false, [
                    Action::input('method', self::t('Phương thức (email/dns/http)', 'Method (email/dns/http)')),
                    Action::input('email', self::t('Email duyệt (nếu chọn email)', 'Approver e-mail (for e-mail method)'), 'text', false),
                ]),
            new Action('resend_approver', self::t('Gửi lại email duyệt', 'Resend approver e-mail'), [['POST /service/@id/webnic_ssl/resend-approver-email']],
                self::simple('POST', '/service/@id/webnic_ssl/resend-approver-email', [], 'approver e-mail sent')),
        ];
    }

    public function overview(ApiClient $api, int $serviceId, ServiceMethods $methods): array
    {
        $cert = $api->run('GET /certificate/' . $serviceId, fn ($sdk) => $sdk->ssl->get($serviceId));
        $service = is_array($cert['service'] ?? null) ? $cert['service'] : [];
        unset($service['csr'], $service['contacts']);
        $data = ['service' => $service];
        $family = self::family($methods);
        if ($family !== null && $methods->has('GET', '/service/@id/' . $family . '/dcv-methods')) {
            $data['dcv_methods'] = $api->get('/service/' . $serviceId . '/' . $family . '/dcv-methods');
        }
        if ($methods->has('GET', '/service/@id/webnic_ssl/auth-info')) {
            $data['validation'] = $api->get('/service/' . $serviceId . '/webnic_ssl/auth-info');
        }

        return $data;
    }

    /** @param mixed $res */
    private static function findPem($res, int $depth = 0): ?string
    {
        if (is_string($res)) {
            return str_contains($res, '-----BEGIN CERTIFICATE-----') ? $res : null;
        }
        if (!is_array($res) || $depth > 4) {
            return null;
        }
        foreach ($res as $v) {
            $pem = self::findPem($v, $depth + 1);
            if ($pem !== null) {
                return $pem;
            }
        }

        return null;
    }
}
