JavaScript files under WebSite are generated, never create or edit them.
Write TypeScript in dev/ts, mirroring the WebSite path:
WebSite/app/modules/Foo/js/bar.js is built from dev/ts/app/modules/Foo/js/bar.ts.
Latte templates still reference the .js file. In imports, keep the .js extension.
Run `make -C dev` after a change: it type-checks, then builds.
Folders listed in dev/tsconfig.check.json must stay free of type errors; add a module there once it is clean.
Use type-only syntax (annotations, `declare`, `as`) when typing existing code, so the JavaScript does not change.

PHP lines must not exceed 140 columns (phpcs, see dev/phpcs.xml), including SQL and HTML inside the nowdocs of the migrators.
In migrators, break long HTML between tags or words. Split a long plain text with the SQL operator `||`, so its value does not change.
Check with `vendor/bin/phpcs --standard=../dev/phpcs.xml app` from WebSite, without `-n`: a long line is only a warning.

DataHelper tests only check that the queried tables and columns exist in the database schema.
Model: `dev/tests/models/BreakingNewsDataHelperTest.php`, method `testQueriedColumnsExistInDatabaseSchema`.
Every table and column used by a query must be listed; `php ../dev/test/CheckMissingTests.php` (from WebSite) verifies it.

## Route tests (`dev/test/FlightRouteTester.php`)

Every new or modified route needs its rows in `dev/test/Database/tests.sqlite` (table `Test`), in the same change.
Also update the export `dev/test/Database/tests.sqlite.sql`.

For each route path:
- one `PUT` row, without user, expecting `405`.

For each route (method and path), rows with `Step` NULL:
- one anonymous row;
- one row per test account already used in the table (one per authorization), with the expected code (`200`, `403`…).

For each route, one simulation row (`Step` not NULL, unique) played by `user@myclub.foo`.
The simulation gives the needed authorization with `/api/registration/add/100/<groupId>` and removes it afterwards.
Use `Query` / `QueryExpectedResponse` to check what a `POST` has written.

A new authorization also needs:
- a group, a member and a `GroupAuthorization` row in `CurrentWebSite::seedTestData()`, plus the data used by its tests;
- one row for that account on **every** existing route;
- the new member added to the expected lists of the queries which select every member.

Route tests run sorted by path (`…/answer` before `…/join`), and each one starts with a new session.