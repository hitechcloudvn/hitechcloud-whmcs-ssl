<?php

/**
 * HiTechCloud SSL/TLS certificates — WHMCS provisioning module (hitechcloud_ssl).
 *
 * Resells HiTechCloud SSL/TLS certificates through the User API. Requires the core addon
 * (modules/addons/hitechcloud, repository hitechcloud-whmcs-core): it holds the API client,
 * the encrypted token, logging, product import and the daily sync.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

const HITECHCLOUD_SSL_CORE_MISSING = 'HiTechCloud core addon is not installed: install hitechcloud-whmcs-core into modules/addons/hitechcloud first.';

function hitechcloud_ssl_core(): ?\HiTechCloud\Reseller\Whmcs\ServerModule
{
    static $module = null;
    if ($module === null) {
        $bootstrap = (defined('ROOTDIR') ? ROOTDIR : dirname(__DIR__, 3)) . '/modules/addons/hitechcloud/bootstrap.php';
        if (!is_file($bootstrap)) {
            return null;
        }
        require_once $bootstrap;
        require_once __DIR__ . '/lib/SslGroup.php';
        $module = hitechcloud_reseller_server_module(new \HiTechCloud\Reseller\Group\SslGroup());
    }

    return $module;
}

/** @return array<string, mixed> */
function hitechcloud_ssl_MetaData(): array
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->metaData() : ['DisplayName' => 'HiTechCloud SSL/TLS certificates (core missing)', 'APIVersion' => '1.1', 'RequiresServer' => false];
}

/** @return array<string, array<string, mixed>> */
function hitechcloud_ssl_ConfigOptions(): array
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->configOptions() : ['Core' => ['Type' => 'text', 'Description' => HITECHCLOUD_SSL_CORE_MISSING]];
}

/**
 * @param array<string, mixed> $params
 * @return array<int|string, string>
 */
function hitechcloud_ssl_ProductLoader(array $params): array
{
    $m = hitechcloud_ssl_core();
    if ($m === null) {
        throw new \RuntimeException(HITECHCLOUD_SSL_CORE_MISSING);
    }

    return $m->productLoader($params);
}

/**
 * @param array<string, mixed> $params
 * @return array{success: bool, error?: string}
 */
function hitechcloud_ssl_TestConnection(array $params): array
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->testConnection($params) : ['success' => false, 'error' => HITECHCLOUD_SSL_CORE_MISSING];
}

/** @param array<string, mixed> $params */
function hitechcloud_ssl_CreateAccount(array $params): string
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->create($params) : HITECHCLOUD_SSL_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_ssl_SuspendAccount(array $params): string
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->suspend($params) : HITECHCLOUD_SSL_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_ssl_UnsuspendAccount(array $params): string
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->unsuspend($params) : HITECHCLOUD_SSL_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_ssl_TerminateAccount(array $params): string
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->terminate($params) : HITECHCLOUD_SSL_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_ssl_ChangePackage(array $params): string
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->changePackage($params) : HITECHCLOUD_SSL_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_ssl_Renew(array $params): string
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->renew($params) : HITECHCLOUD_SSL_CORE_MISSING;
}

/**
 * @param array<string, mixed> $params
 * @return array<string, string>
 */
function hitechcloud_ssl_AdminServicesTabFields(array $params): array
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->adminServicesTabFields($params) : ['HiTechCloud' => HITECHCLOUD_SSL_CORE_MISSING];
}

/** @param array<string, mixed> $params */
function hitechcloud_ssl_AdminServicesTabFieldsSave(array $params): void
{
    $m = hitechcloud_ssl_core();
    if ($m !== null) {
        $m->adminServicesTabFieldsSave($params);
    }
}

/** @return array<string, string> */
function hitechcloud_ssl_AdminCustomButtonArray(): array
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->adminButtons() : [];
}

/** @param array<string, mixed> $params */
function hitechcloud_ssl_syncnow(array $params): string
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->syncNow($params) : HITECHCLOUD_SSL_CORE_MISSING;
}

/**
 * @param array<string, mixed> $params
 * @return array<string, mixed>
 */
function hitechcloud_ssl_ClientArea(array $params): array
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->clientArea($params) : ['templatefile' => 'templates/clientarea', 'vars' => ['hc_error' => HITECHCLOUD_SSL_CORE_MISSING, 'hc_actions' => [], 'hc_sections' => [], 'hc_result' => null]];
}

/** @param array<string, mixed> $params */
function hitechcloud_ssl_action_refresh_status(array $params): string
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->runAction($params, 'refresh_status')->whmcs() : HITECHCLOUD_SSL_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_ssl_action_download(array $params): string
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->runAction($params, 'download')->whmcs() : HITECHCLOUD_SSL_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_ssl_action_change_dcv(array $params): string
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->runAction($params, 'change_dcv')->whmcs() : HITECHCLOUD_SSL_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_ssl_action_resend_approver(array $params): string
{
    $m = hitechcloud_ssl_core();

    return $m !== null ? $m->runAction($params, 'resend_approver')->whmcs() : HITECHCLOUD_SSL_CORE_MISSING;
}

