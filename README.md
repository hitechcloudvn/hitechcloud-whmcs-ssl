<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud SSL Certificates for WHMCS: SSL Certificates from HiTechCloud as a WHMCS product: order, renewal and customer controls"></p>

# HiTechCloud SSL Certificates for WHMCS

**English** · [Tiếng Việt](README.vi.md)

WHMCS provisioning module `hitechcloud_ssl` for resellers of HiTechCloud. It sells SSL/TLS certificates, and calls the public User API of [my.hitechcloud.vn](https://my.hitechcloud.vn) to order, renew, suspend and cancel each service. It needs the core addon [hitechcloud-whmcs-core](https://github.com/hitechcloudvn/hitechcloud-whmcs-core), which stores the credentials, imports products and runs the daily sync.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-whmcs-ssl-en.pptx), [PDF](docs/presentation/hitechcloud-whmcs-ssl-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What the WHMCS module does: Certificate order; Order with a CSR; Validation and download; Renewal and upgrade; Clear suspension; Admin service tab"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Customer pays → Module orders → Invoice settled → Certificate ordered"></p>

## Function mapping

| WHMCS function | What happens upstream |
|---|---|
| CreateAccount | `POST /certificate/order` (CSR, approver e-mail and server software from product custom fields, years from the billing cycle), then the invoice is paid from your credit. Idempotent: a retry after a failed payment pays the same invoice, never orders twice |
| SuspendAccount | The User API has no suspend for this service type: suspend is local only and the module says so in the service note. |
| UnsuspendAccount | Reverses what suspend did (power on if it powered off) |
| TerminateAccount | `POST /service/{id}/cancel`: a cancellation request, at the end of the upstream period or immediately (setting "On terminate"). Reported as a request, not as a completed deletion |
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

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
