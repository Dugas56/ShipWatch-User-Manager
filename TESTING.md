# Release verification

Date: 2027-01-01

## Verified — 1.0.1-RC2

- Official phpBB 3.3.20 Git tag: c4e9e9810451caa6e1b876d8bd6cb044e065e8cd.
- Disposable Docker environment: PHP 8.2.37, SQLite3, loopback-only HTTP, one CPU / 768 MB limit, synthetic accounts, email disabled.
- Installation, extension enable, disable and purge succeeded.
- Real HTTP tests: anonymous and ordinary registered-user requests returned HTTP 403; founder login and dashboard succeeded; branding and synthetic member details rendered; no-store and no-referrer headers present; empty results, username/sort, pending filter and registered-group filter worked; SQL-like search did not return members; script-like input did not render as executable markup.
- Official EPV commit 8ecb57b61a23a7925b0adbf7b53016e4efee4a24: zero fatal, errors, warnings and notices on packaged RC2 directory.
- RC1 PHP syntax and mock controller smoke checks passed (12 mock assertions). RC2 controller also passed syntax checks.
- No changes were made to the production forum. No real member data is included.

## Still required for official validation / stable release

- Confirm actual mobile and custom-theme rendering, URL rewriting, native ACP action links and founder safeguards; test moderators and administrators lacking a_user separately.
- Exercise pending/inactive test fixtures, non-ASCII usernames, selections and pagination above 50 members on a larger synthetic dataset; test other supported PHP versions and database backends.
- Independently audit privacy/security and submit the exact archive to phpBB's Customisation Database for team validation.

This is a release candidate, not an officially validated or stable extension.\n