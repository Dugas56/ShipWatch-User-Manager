# Release verification

Date: 2027-01-01

## Verified

- Live 1.0.0 source identified and copied read-only from the existing forum extension directory.
- The live installation is in use; its administrator-facing user listing was observed.
- Candidate PHP controller, listener and language file passed PHP 8.2.12 syntax checks.
- Mock controller smoke test passed 12 checks: denial before DB access, unregistered-account denial, search escaping delegated to DB layer, pending/group filters, selection filtering, sort fallback, pagination, filter state and privacy headers.
- Composer JSON parsed; all referenced extension-language keys exist; no known live-host identifiers, member email domains or forum session IDs in the candidate package.

## Still required before public stable release

Use a fresh non-production phpBB 3.3 installation with synthetic member data.

- Enable/disable/uninstall; clear cache and verify no core edits.
- Test prosilver on desktop and mobile, with URL rewriting enabled and disabled.
- Verify direct access is denied for logged-out users, normal users, and moderators/admins lacking a_user.
- Verify the listing, special characters and UTF-8, malicious input and output escaping, account types, group memberships, pagination above 50 members, selected-only behavior, and empty results.
- Verify native ACP links and founder protections; ensure no account-changing operation is performed by the extension.
- Verify no member data is transmitted externally and the attribution sends no Referer.
- Test supported PHP versions for the target phpBB release; inspect real SQL execution and query performance with representative data.
- Run the official Extension Pre Validator (EPV). Address warnings/errors and submit the exact reviewed archive for phpBB validation.

The mock tests are not a substitute for phpBB integration/security tests. This candidate is not approved for public stable distribution yet.
