<p align="center"><img src="images/banner-en.png" alt="HiTechCloud SSL Certificates for WHMCS"></p>

# HiTechCloud SSL Certificates for WHMCS: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

SSL Certificates from HiTechCloud as a WHMCS product: order, renewal and customer controls.

Download: [PowerPoint](hitechcloud-whmcs-ssl-en.pptx) · [PDF](hitechcloud-whmcs-ssl-en.pdf)

## Certificates sold, renewed and billed in one place

| Before | With this project |
| --- | --- |
| Certificates are ordered by hand and renewals are forgotten | CreateAccount places the order and pays it from your credit |
| A failed payment can turn into a second order | A retry pays the same invoice and never orders twice |
| Customers ask support whether the certificate is issued | Validation status and certificate download on the service page |

## What the WHMCS module does

<img src="images/features-en.png" alt="Certificate order; Order with a CSR; Validation and download; Renewal and upgrade; Clear suspension; Admin service tab">

## From paid invoice to a certificate order

<img src="images/flow-en.png" alt="Customer pays → Module orders → Invoice settled → Certificate ordered">

## What the zip contains and needs

| Part | What it does |
| --- | --- |
| hitechcloud_ssl.php | WHMCS functions: create, suspend, renew, terminate, change package, client and admin areas |
| lib/SslGroup.php | Actions, product keywords and service overview of this group |
| templates/clientarea.tpl | Service page the customer sees |
| hitechcloud-whmcs-core | Required addon: credentials, HTTP client on the official PHP SDK, import, daily sync |

## Install on WHMCS

1. Install and configure hitechcloud-whmcs-core
2. Unzip this module into the WHMCS root
3. Import products of this group in Addons, HiTechCloud Reseller
4. Check price and description, then unhide the products

```bash
unzip hitechcloud-whmcs-ssl-<version>.zip \
  -d /path/to/whmcs

# Addons > HiTechCloud Reseller > Import
#   module: hitechcloud_ssl
# optional: System Settings > Servers
#   type: hitechcloud_ssl
#   hostname: ote.hitechcloud.vn (test)
#   password: your API token
```

## Check these before you sell

- **Core addon required.** The module does not run without hitechcloud-whmcs-core: WHMCS 8.x, PHP 8.1 to 8.4
- **Terminate is a request.** Cancellation is sent for end of period or immediately; it is reported as a request, not as a finished deletion
- **Test on OTE first.** The automated tests use WHMCS stand-ins and a mocked API. OTE simulates writes, nothing is provisioned or billed
- **A CSR is required.** Add product custom fields named CSR, Approver Email and Server Software; without a CSR the order is refused

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-whmcs-ssl-en.pdf)
