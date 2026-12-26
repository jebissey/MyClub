JavaScript files under WebSite are generated, never create or edit them.
Write TypeScript in dev/ts, mirroring the WebSite path:
WebSite/app/modules/Foo/js/bar.js is built from dev/ts/app/modules/Foo/js/bar.ts.
Latte templates still reference the .js file. In imports, keep the .js extension.
Run `make -C dev` after a change: it type-checks, then builds.
Folders listed in dev/tsconfig.check.json must stay free of type errors; add a module there once it is clean.
Use type-only syntax (annotations, `declare`, `as`) when typing existing code, so the JavaScript does not change.
