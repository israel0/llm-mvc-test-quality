## Human Baseline (gold standard)

| Test Suite | Tests | Assertions | Pass Rate | Controller Line Coverage |
|------------|-------|------------|-----------|--------------------------|
| ApplyCouponTest (manual) | 4 | 7 | 100% | 90.00% (27/30) |

### Notes
- Coverage measured with Xdebug 3.5.3 / PHPUnit 12.5.45
- Coverage command: `./vendor/bin/phpunit --filter=ApplyCouponTest --coverage-text`
- 3 uncovered lines in ApplyCouponController — identify them before proceeding