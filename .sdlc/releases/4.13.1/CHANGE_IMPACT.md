# Change Impact Assessment: 4.13.1

## Risk Level: Low

- Number of issues: 1
- API changes: no
- Database changes: no
- Breaking changes: no

## Affected Areas

- Form submission handling: a malformed field value is rejected by validation instead of raising an error.

## Rollback Plan

Release 4.13.0 again from tag 4.13.0 (the WordPress.org SVN tag 4.13.0 stays available).

## Monitoring

- Support forum: reports of valid submissions being rejected.
