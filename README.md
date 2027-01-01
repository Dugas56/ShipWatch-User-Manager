# ShipWatch User Manager

**Brought to you by [ShipWatch — Ship & Air Watch](https://shipwatch.atlanticlink.ca/).**

A searchable, administrator-only user directory for phpBB 3.3, presented in the board's own theme. It is designed to make everyday user administration easier without replacing phpBB's own account-changing tools.

**Release status:** 1.0.1-RC2 — candidate for independent testing; not yet an approved phpBB extension.

## Features

- Username search; account status and group filters.
- Sort by registration date, username or last visit.
- Review up to 50 members per page and narrow the list to selected accounts.
- View account email, default group, registration and last-visit dates, and post count.
- Open an individual account or inactive-account management in phpBB's native ACP.
- No extra database tables, external scripts, telemetry or mandatory remote services.

## Installation

1. Back up your board and test on a non-production copy first.
2. Extract the ZIP into your board's `ext/` folder, retaining the `shipwatch/usermanager/` hierarchy. The installed file must be `ext/shipwatch/usermanager/composer.json`.
3. In ACP → Customise → Manage extensions, enable **ShipWatch User Manager**.
4. Sign in with the administrator user-management permission (`a_user`). Use **Manage Users** in the board navigation.
5. If the link does not appear on a custom theme, confirm permissions and try prosilver.

**Intended compatibility:** phpBB 3.3.x and the PHP versions supported by the installed phpBB version. A clean phpBB 3.3.20 / PHP 8.2.37 / SQLite3 integration smoke test and EPV passed; broader compatibility testing is pending. Use a currently supported, security-patched PHP/phpBB combination.

## Security and privacy

The listing is read-only; all activation, reminders, deletion and other edits remain under phpBB's native ACLs and confirmation procedures. The extension itself permits access only to registered accounts with `a_user`, excludes anonymous and ignored accounts, uses phpBB's database abstraction for search and selected IDs, bounds results, and sends private/no-store and no-index headers. The credit link has no-referrer protection and does not send member data to ShipWatch. No real member data is included in this package.

## Uninstall

Disable the extension in ACP → Customise → Manage extensions. Use Delete data if desired, then remove only the `ext/shipwatch/usermanager/` directory. No core file changes or extension-specific database tables are required.

## License and support

GNU General Public License version 2 only. See license.txt. Developed with AI assistance and intended for human review and maintenance. For release questions, visit the ShipWatch website. This candidate is not affiliated with or endorsed by phpBB Limited.
