# Version Contract: 4.13.1

**Date:** 2026-12-09

## Canonical Source

The plugin header `Version:` and `CSCF_VERSION_NUM` in clean-and-simple-contact-form-by-meg-nicholas.php, and `Stable tag:` in readme.txt, plus package.json, package-lock.json, the .pot file and the changelog section. All of them are written and read back by `scripts/release/bump-version.sh`.

## Expected State After Deploy

- main contains the version sources at 4.13.1
- Tag `4.13.1` is on that HEAD; Build Release creates the GitHub release and the WordPress.org SVN tag 4.13.1

## Required Deploy Command

```
/tk-deploy live
```
