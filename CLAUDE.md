JavaScript files under WebSite are generated, never create or edit them.
Write TypeScript in dev/ts, mirroring the WebSite path:
WebSite/app/modules/Foo/js/bar.js is built from dev/ts/app/modules/Foo/js/bar.ts.
Latte templates still reference the .js file. In imports, keep the .js extension.