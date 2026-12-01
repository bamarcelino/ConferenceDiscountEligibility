# Conference Discount Eligibility 1.4.2

Patch release adding explicit compatibility with Leconfe 1.5.2 and 1.5.3 while preserving support for Leconfe 1.5.1, 1.5.0 and 1.4.6.

## Why

The compatibility guard accepts only listed Leconfe versions. On Leconfe 1.5.3 the 1.4.1 guard throws during Scheduled Conference boot, which results in HTTP 500 responses on the frontend and in the panel.

## What changed

- `CompatibilityGuard::SUPPORTED_LECONFE_VERSIONS` now lists 1.4.6, 1.5.0, 1.5.1, 1.5.2 and 1.5.3; the target version is 1.5.3.
- The method-signature checks for `PaymentManager::queue()` and `PaymentManager::fulfillQueued()` are unchanged, and unlisted versions are still rejected.

## Verification

- `app/Managers/PaymentManager.php` compared across the official Leconfe tags 1.5.1, 1.5.2 and 1.5.3: no differences.
- Package test suite and runtime simulations executed with the widened version list.
- Exercised on a local Leconfe 1.5.3 installation together with the Scientia Conferences plugins.

A real payment was not performed as part of this release.
