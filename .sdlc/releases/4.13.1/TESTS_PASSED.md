# Tests Passed: 4.13.1

**Date:** 2026-12-08T11:45:35Z
**Commit:** 35e7c1375eaced59bcc64668facb305af997b11d
**Tracked changes at run time:** 0

| Gate | Result |
|---|---|
| composer install | pass |
| composer validate --strict | pass |
| composer run check | pass |
| version consistency | pass |
| build (composer run build) | pass |
| Plugin Check | not run locally (no plugin-check script); CI runs it on the built zip |
| PHPUnit (npm test) | pass |

PHPUnit summaries:

    OK (48 tests, 97 assertions)

Full output: tests.log (not committed).
