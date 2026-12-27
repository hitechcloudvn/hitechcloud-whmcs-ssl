# HiTechCloud SSL/TLS certificates for WHMCS

[Tiếng Việt](README.vi.md)

WHMCS provisioning module `hitechcloud_ssl`: resell HiTechCloud **SSL/TLS certificates** services through the
public User API of my.hitechcloud.vn. Needs the core addon
[hitechcloud-whmcs-core](https://github.com/hitechcloudvn/hitechcloud-whmcs-core), which holds the credentials, the HTTP client
(official PHP SDK), product import and the daily sync.

## Function mapping

| WHMCS function | What happens upstream |
|---|---|
| CreateAccount | `POST /order/{product}` (cycle from the service, configurable options mapped to upstream custom fields), then the invoice is paid from your credit. Idempotent: a retry after a failed payment pays the same invoice, never orders twice |
| SuspendAccount | The User API has no suspend for this service type: suspend is local only and the module says so in the service note. |
| UnsuspendAccount | Reverses what suspend did (power on if it powered off) |
| TerminateAccount | `POST /service/{id}/cancel` — a cancellation request, at the end of the upstream period or immediately (setting "On terminate"). Reported as a request, not as a completed deletion |
| Renew | `POST /service/{id}/renew`, invoice paid from credit |
| ChangePackage | Only if the service offers the new product in `GET /service/{id}/upgrade`; otherwise refused with a clear error |
| TestConnection | `GET /details` with the server's token |
| Client area | Service details from the API (secrets never shown) and the actions below |
| Admin | Service tab: upstream ID (type an ID to link an existing upstream service), status, next due, order / invoice, notes. Buttons: "Sync from HiTechCloud" and every action below that needs no input (actions with input are in the client area) |



SSL products need product custom fields **CSR** (required), **Approver Email** and **Server Software**; the order goes to `POST /certificate/order`.

## Service actions

An action is shown only when `GET /service/{id}/methods` lists its route for that service, so a
client never gets a button the upstream service cannot do.

| Key | Action | Who | Upstream route |
|---|---|---|---|
| `refresh_status` | Refresh status | client + admin | `GET /service/@id/webnic_ssl_v3/status` or `GET /service/@id/webnic_ssl/status` or `GET /service/@id/daousign_ssl_v2/status` or `GET /service/@id/daousign_ssl/status` |
| `download` | Download certificate | client + admin | `GET /service/@id/webnic_ssl_v3/certificate` or `GET /service/@id/webnic_ssl/certificate` or `GET /service/@id/daousign_ssl_v2/certificate` or `GET /service/@id/daousign_ssl/certificate` or `GET /certificate/@id/crt` |
| `change_dcv` | Change domain validation method | client + admin | `POST /service/@id/webnic_ssl/change-dcv-method` |
| `resend_approver` | Resend approver e-mail | client + admin | `POST /service/@id/webnic_ssl/resend-approver-email` |

## Installation

1. Install and configure [hitechcloud-whmcs-core](https://github.com/hitechcloudvn/hitechcloud-whmcs-core) first.
2. Unzip `hitechcloud-whmcs-ssl-<version>.zip` into the WHMCS root (it contains `modules/servers/hitechcloud_ssl`).
3. Optional: System Settings → Servers → add a server of type **hitechcloud_ssl** with hostname
   `api.hitechcloud.vn` or `ote.hitechcloud.vn` and the token as password, to use another token
   than the one stored in the addon.
4. Addons → HiTechCloud Reseller → Import: choose products of this group (matched by:
   ssl, certificate, chứng chỉ) and module `hitechcloud_ssl`. Or create a product yourself, module `hitechcloud_ssl`, and
   pick the upstream product in "Upstream product ID".

## Product settings

| Setting | Meaning |
|---|---|
| Upstream product ID | HiTechCloud product ID (filled in by the import) |
| Billing cycle | `auto` = the WHMCS service cycle, or a fixed upstream cycle |
| On suspend | `local` or `poweroff` (only where the service supports it) |
| On terminate | `end` = end of upstream period, `immediate` |
| Auto-pay upstream | Pay upstream invoices from your credit |
| Option map | `WHMCS option name = upstream custom field ID`, one per line |
| Client actions | Let clients use the actions in the client area |

## Testing on OTE

Set the environment to `ote` in the addon (or use `ote.hitechcloud.vn` as server hostname). OTE
answers like production but simulates writes; nothing is provisioned or billed.

## Development

Tests need the core next to the module: `git clone https://github.com/hitechcloudvn/hitechcloud-whmcs-core core
&& composer install --working-dir=core`, then `core/modules/addons/hitechcloud/vendor/bin/phpunit`.

## License

MIT, see [LICENSE](LICENSE).
