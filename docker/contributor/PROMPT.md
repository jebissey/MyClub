I want to add a module to MyClub: https://github.com/jebissey/MyClub

My need (who does what, on which page, with which information, who is allowed):
<describe it here, in your own language, with examples>

Please:
1. Clone the latest `main` branch and follow `CLAUDE.md`.
2. Ask me your questions before writing any code.
3. Write all code and comments in English, with translations, tests and route tests.
4. Give me one downloadable file named `myclub-<module>.patch`, built with
   `git add -A && git diff --cached --binary`, complete against `main`,
   and checked with `git apply --check` on a clean clone.

If I send you an error log later, give me a new complete patch against `main`, not an increment.
