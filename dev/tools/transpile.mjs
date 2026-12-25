// Transpiles one TypeScript source file into one JavaScript file (no type checking).
// Usage: node transpile.mjs <source.ts> <target.js>
import { readFileSync, writeFileSync } from 'node:fs';
import ts from 'typescript';

const [source, target] = process.argv.slice(2);
const { outputText, diagnostics } = ts.transpileModule(readFileSync(source, 'utf8'), {
    fileName: source,
    reportDiagnostics: true,
    compilerOptions: {
        target: ts.ScriptTarget.ESNext,
        module: ts.ModuleKind.ESNext,
        // Keep every import exactly as written
        verbatimModuleSyntax: true,
        newLine: ts.NewLineKind.LineFeed,
    },
});

if (diagnostics.length > 0) {
    for (const diagnostic of diagnostics) {
        const { line } = diagnostic.file.getLineAndCharacterOfPosition(diagnostic.start);
        console.error(`${source}:${line + 1}: ${ts.flattenDiagnosticMessageText(diagnostic.messageText, '\n')}`);
    }
    process.exit(1);
}

writeFileSync(target, outputText);
