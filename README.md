# Shooters Hub WooCommerce Sync

Standalone WooCommerce plugin for syncing a vendor catalog into The Shooters Hub Swap Meet.

## What It Does

- Syncs WooCommerce products to Shooters Hub vendor listings.
- Uses a Shooters Hub brand identity as the public seller.
- Supports one Shooters Hub brand with zero or many manager UIDs.
- Defaults to syncing all products and publishing immediately.
- Keeps out-of-stock products visible as out of stock.
- Tombstones deleted WooCommerce products as removed listings in Shooters Hub.
- Supports Shooters Hub listing pages, direct store links, or both.
- Includes whitelist and blacklist controls by product, category, tag, and SKU.
- Queues product syncs through Action Scheduler when available.
- Sends WooCommerce thumbnails and image URLs for Swap Meet display.

## Requirements

- WordPress with WooCommerce installed.
- A Shooters Hub brand record for the vendor.
- A Shooters Hub vendor store sync key created for that brand.

## Admin Pages

After activation, open **Shooters Hub Sync** in WordPress admin.

- **Connection**: API base URL, sync key, store ID, store URL, brand ID, buyer flow, publish mode. The default API base is the direct Shooters Hub Firebase Functions API endpoint.
- **Products**: all products, in-stock filter, per-product sync, per-product whitelist/blacklist.
- **Rules**: global all-products/in-stock mode, category/tag whitelist and blacklist, SKU blacklist (one exact SKU per line, including `0`), optional category mapping JSON.
- **Sync Log**: recent sync requests and API responses.

## Default Behavior

The plugin is intentionally broad by default:

- `sync_scope`: all products
- `publish_mode`: active
- `link_mode`: Shooters Hub listing page
- out of stock: synced and visible
- deleted/trashed products: sent as deleted so Shooters Hub can mark the listing removed

## Category Mapping JSON

Rules can provide a JSON object keyed by Woo category or tag slug:

```json
{
  "scopes": { "category": "optics", "productType": "optic" },
  "reloading": { "category": "reloading", "productType": "reloading" },
  "bipods": { "category": "accessories", "productType": "accessory" }
}
```

If no rule matches, Shooters Hub applies its own category hints and then falls back to accessories.

## Release

Push a `v`-prefixed Git tag such as `v1.2.3` to trigger the release automation. The tag version (without the `v`) must match the plugin header version.

- **Package release** ([`.github/workflows/package-release.yml`](.github/workflows/package-release.yml)) builds an installable plugin ZIP and uploads it as a GitHub Actions artifact.
- **Plugin Release** ([`.github/workflows/release.yml`](.github/workflows/release.yml)) validates the version and publishes the release through the configured update service.

Both workflows can also be run manually with `workflow_dispatch`.

## License

GPL-2.0-or-later. See [`LICENSE`](LICENSE).

These licensing choices are guided by Fortney Manufacturing LLC's [Open Source, Community Stewardship & Intellectual Property Policy](https://github.com/FortneyManufacturingLLC/governance#readme), which explains how we choose licenses, handle contributions, and offer alternative commercial licensing.

## Shared domain requirements

[System requirements](docs/SRS.md) (compact profile) · [Contributing](CONTRIBUTING.md) · [Health](docs/srs-health.md) · [Evidence](docs/srs-evidence.md) · [Index](docs/srs-index.md)

The proposed baseline describes the shared domain scope. Verification of product behavior remains open.
