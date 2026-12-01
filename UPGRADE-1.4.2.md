# Upgrade to 1.4.2

Version 1.4.2 only widens the supported Leconfe versions to include 1.5.2 and 1.5.3. It contains no database migration and no change to discount behaviour.

## Order of operations when upgrading Leconfe to 1.5.2 or 1.5.3

1. Install Conference Discount Eligibility 1.4.2 while the installation is still on its current Leconfe version (1.4.6, 1.5.0 or 1.5.1 remain supported).
2. Confirm that a Scheduled Conference frontend page and its panel open normally.
3. Upgrade the Leconfe core.

Installing the plugin first avoids the HTTP 500 responses that 1.4.1 produces on Leconfe 1.5.3, where its compatibility guard rejects the unlisted core version.

## Rollback

Reinstall the 1.4.1 package. Do this only on Leconfe 1.5.1 or earlier.
