## Human Baseline (gold standard)

| Test Suite | Tests | Assertions | Pass Rate | Controller Line Coverage |
|------------|-------|------------|-----------|--------------------------|
| ApplyCouponTest (manual) | 4 | 7 | 100% | 90.00% (27/30) |

### Uncovered Branches (3 lines)
- `abort(404)` — coupon not found
- `abort(422)` — coupon inactive
- `abort(422)` — coupon already applied

These branches are not exercised by the manual baseline. An LLM-generated test suite that claims "full coverage" but does not assert on these behaviors is a candidate for the coverage-correctness gap.

### Notes
- Coverage measured with Xdebug 3.5.3 / PHPUnit 12.5.45
- Coverage command: `./vendor/bin/phpunit --filter=ApplyCouponTest --coverage-text`
- HTML report: `experiments/results/coverage-human/` (gitignored)