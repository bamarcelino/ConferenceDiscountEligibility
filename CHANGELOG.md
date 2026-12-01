# Changelog

## 1.4.2 - 2026-12-01 - Leconfe 1.5.2 and 1.5.3 Compatibility

- Added explicit compatibility with Leconfe 1.5.2 and 1.5.3 while preserving support for 1.5.1, 1.5.0 and 1.4.6.
- Root cause addressed: the 1.4.1 compatibility guard accepts only the listed versions and rejects 1.5.3 during Scheduled Conference boot, which produces HTTP 500 responses after a core upgrade.
- Verified against the official Leconfe tags: `app/Managers/PaymentManager.php` is identical in 1.5.1, 1.5.2 and 1.5.3, so the `queue()` and `fulfillQueued()` contract used by the plugin is unchanged.
- No change to discount rules, coupons, institutional domains, audit log or the payment flow. No database migration.

## 1.4.1 - 2026-09-09 - Leconfe 1.5.1 Compatibility

- Added explicit compatibility with Leconfe 1.5.1 while preserving support for Leconfe 1.5.0 and 1.4.6.
- Fixed HTTP 500 responses on Scheduled Conference frontend and backend after upgrading Leconfe from 1.5.0 to 1.5.1.
- Root cause: the 1.4.0 compatibility guard rejected Leconfe 1.5.1 before plugin boot completed.
- Verified the official Leconfe 1.5.0...1.5.1 diff; the native `PaymentManager::queue()` and `PaymentManager::fulfillQueued()` contracts used by this plugin are unchanged.
- Retained the runtime signature guards for both native payment methods.
- No schema migration or stored-data rewrite is required.
- Existing discounts, free-text reasons, coupon campaigns, encrypted codes, redemptions, snapshots, invoices, receipts, reports, and audit logs are preserved.

## 1.4.0 - 2026-09-02 - Leconfe 1.5 Compatibility

- Added explicit compatibility with Leconfe 1.5.0 while preserving Leconfe 1.4.6 support.
- Adapted suppression of completed full-discount payment notifications to Leconfe 1.5's new public `paymentId` notification contract.
- Retained the legacy participant/submission relation path used by Leconfe 1.4.6, with no stored-data conversion.
- Added a compatibility guard for the native `PaymentManager::fulfillQueued()` signature used by zero-value completion.
- Added the standard Composer `test` script used by Leconfe 1.5 plugin test discovery.
- Verified the plugin lifecycle, hook, payment, metadata, role, and framework boundaries against both official Leconfe source tags.
- Added isolated runtime simulations for both notification shapes and both supported Leconfe versions.
- No schema migration is required; existing discounts, reasons, coupons, encrypted codes, redemptions, snapshots, reports, and audit records are preserved.

## 1.3.2 - 2026-09-02 - Free-text Reasons and Form Stability

- Replaced the predefined Reason dropdown, hidden composed value, and reactive callbacks with one required free-text field.
- Preserved every existing reason exactly as stored; no migration or data rewrite is required.
- Applied the simplified field to individual, email, institutional-domain, and coupon-campaign create/edit forms.
- Removed unused organization-specific reason mappings and preset translations.
- Added regression coverage that forbids hidden, select, hydration, update, and non-dehydrated state logic in the shared Reason form.

## 1.3.1 - 2026-08-04 - Secure Coupon Code Reveal

- Added a **Reveal code** action to Coupon Campaigns for authorized administrators.
- Preserved keyed HMAC hashes for coupon lookup and added a separate Laravel authenticated-encrypted value for administrative recovery.
- Stored generated, manually entered, and regenerated codes through the encrypted Eloquent cast.
- Added schema version 4 and an idempotent nullable `code_encrypted` column.
- Kept legacy campaign hashes, hints, redemptions, and usability unchanged; older full codes cannot be reconstructed and require one regeneration to enable reveal.
- Excluded encrypted payloads from model serialization and audit old/new values.
- Added decryption-failure handling and English, Brazilian Portuguese, Portuguese, and Spanish interface messages.
- Fixed HTTP 500 responses on all create/edit discount and coupon forms by removing an unsupported `maxLength()` call from Filament 3.3.52's hidden reason field.

## 1.3.0 - 2026-08-04 - Reliable Discovery and Generic Reasons

- Marked the plugin manifest as sitewide so Leconfe 1.4.6 uses one enablement record across administration, conference, and scheduled-conference contexts.
- Enabled the plugin by default after upload and added a guarded plugin-page link, removing the need for a saved/direct URL to make the installation visible.
- Kept all operational resources and queries restricted to Scheduled Conference panels.
- Added a defensive entrypoint error for source archives that do not contain the release autoloader.
- Replaced CLAEC-specific reason presets with nine generic choices suitable for any organization.
- Added mandatory administrator text when **Other** is selected and optional details for every reason.
- Mapped CLAEC and Research4Life legacy values to generic categories while retaining the original text; arbitrary historical values remain available as custom reasons.
- Added English, Brazilian Portuguese, Portuguese, and Spanish translations and reason compatibility tests.
- No schema migration is required; existing rules, snapshots, coupons, reports, and audit records are unchanged.

## 1.2.1 - 2026-07-17 - Automatic Completion for 100% Discounts

- Added automatic completion when a valid automatic rule or coupon reduces the complete native Payment total to zero.
- Uses Leconfe's native `PaymentManager::fulfillQueued()` with payment method `full_discount`; no PayPal checkout is created for zero-value payments.
- Preserves invoice, receipt, snapshot, audit history, paid state, and coupon consumption.
- Suppresses queued Participant/Submission "Payment Required" notifications after zero-value completion and sends the native `PaymentConfirmed` notification after commit.
- Keeps payments pending when non-discounted add-ons leave a positive remainder.
- Added zero-total handling to payment creation, coupon application/removal, explicit recalculation, and native fee-edit snapshot reapplication.
- Added English, Portuguese, Brazilian Portuguese, and Spanish zero-payment messages.
- No schema migration is required; all 1.2.0 data is preserved.

## 1.2.0 - 2026-07-17 - Coupon Campaigns and Payment-Page Redemption

- Added Scheduled Conference **Coupon Campaigns** administration.
- Added secure automatic code generation and custom code entry.
- Added keyed coupon-code hashing; full codes are never stored in plaintext.
- Added coupon validity, global usage limits, per-user limits, native payment-type scope, and optional payment-fee scope.
- Added a Livewire coupon field to unpaid Participant Payment and Submission Payment pages through the official `PaymentManager::getPaymentMethodInfolist` hook.
- Added server-side rate limiting and cross-conference/payment authorization checks.
- Added transactional coupon reservation, release, replacement, and paid-payment consumption.
- Added selection with existing automatic rules; discounts remain non-cumulative and the highest percentage wins.
- Prevented a lower second coupon from replacing an existing higher reserved coupon.
- Added coupon snapshots, invoice/receipt discount lines, Payment Detail state, settings toggle, and audit events.
- Added schema version 3 and idempotent migration/rollback support.
- Added English, Portuguese, Brazilian Portuguese, and Spanish coupon translations.
- Kept PayPal checkout, return validation, payment completion, and transaction metadata fully delegated to Paypal Payment 1.1.0.

## 1.1.0 — 2026-07-17 — Participant and Submission Payments

- Expanded automatic discount creation from participant fees to both native Leconfe 1.4.6 payment types: participant and submission fees.
- Expanded safe unpaid-payment recalculation for direct-user, exact-email, and institutional-domain rules to both payment types.
- Preserved the same server-side minor-unit calculation, snapshot, negative invoice line, audit trail, and official PayPal flow for submission fees.
- Added a centralized allow-list so unknown future payment types remain untouched.
- Added payment-type visibility to the dedicated Discount Payment Report and CSV export.
- Updated interface text and documentation in English, Portuguese, Brazilian Portuguese, and Spanish.
- No database migration or core-file modification is required.

## 1.0.3 — 2026-07-17

- Added exact, case-insensitive email matching against the author list of an eligible submission in the same scheduled conference.
- Preserved submission-owner and linked participant/Author evidence.
- Continued to reject the global self-assignable Author role when it is not backed by a submission.
- Added source-contract and standalone tests for `submission_author_email` evidence.
- Documented Chrome/Livewire session isolation for administrators testing multiple accounts in parallel.

## 1.0.2 — 2026-07-17

- Added per-domain identity verification policies.
- Preserved verified-email-only as the secure domain default for all existing rules.
- Added an explicit confirmed-author fallback for the same scheduled conference.
- Accepted only concrete submission ownership or participant/Author linkage; self-assigned Author role and author-email metadata alone are not proof.
- Added schema version 2 and an idempotent `identity_policy` column.
- Added author-evidence snapshots, Payment Detail/report visibility, CSV report field, audit context, and recalculation statistics.
- Added English, Portuguese, Brazilian Portuguese, and Spanish interface text.
- Added source-contract and standalone tests for identity policy, status gating, conference scoping, and evidence preservation.

## 1.0.1 — 2026-07-17

- Fix the Audit Log detail page that returned HTTP 500 for JSON payloads.
- Show recalculation results instead of a generic success message, including matched, discounted, unchanged, skipped, paid, failed, and unverified-domain counts.
- Record recalculation failures in the audit trail and send the technical exception to the Laravel log instead of swallowing it silently.
- Distinguish recalculations that completed without an eligible discount.
- Add an exact-user warning because similar email addresses and different user IDs are intentionally not interchangeable.
- Execute recalculation toggles on rule edit forms instead of discarding them.
- Safely render nested and invalid-UTF-8 audit payloads as scalar JSON text.
- No schema changes; existing rules, payments, snapshots, and audit records are preserved.

## 1.0.0 — 2026-07-16

- Initial Leconfe 1.4.6 / PaypalPayment 1.1.0 release.
- Direct-user, exact-email, verified-domain, and CSV eligibility.
- Integer minor-unit calculation, snapshots, audit log, pending-payment recalculation, registration preview, Payment Detail section, invoice/receipt itemization, and dedicated discount report.
