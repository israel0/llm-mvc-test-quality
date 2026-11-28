# LLM-Generated Integration Tests for MVC Frameworks: Coverage vs. Correctness

## Research Question
When LLMs generate integration tests for MVC web frameworks, is there a trade-off between line coverage achieved and the test's actual verification power (measured via mutation detection)?

## Status
Phase 1: Scaffolding and single-endpoint pilot (in progress)

## Experimental Target
Laravel e-commerce endpoint: `POST /api/orders/{order}/apply-coupon`

## Models Under Evaluation
- GPT-4o (OpenAI)
- Claude Sonnet 4.5 (Anthropic)

## Metrics
- Line coverage (php artisan test --coverage)
- Mutation detection rate (manual mutation injection)
- Assertion density (meaningful assertions per test)

## Repository Structure
- `/app` — Laravel application (experimental target)
- `/tests/Feature/ApplyCouponTest.php` — Human gold-standard baseline
- `/experiments/prompts/` — Prompt templates sent to LLMs
- `/experiments/outputs/` — Raw LLM-generated test files
- `/experiments/results/` — Measured results tables
- `/experiments/mutations/` — Mutation diffs and detection records

## Timeline
- Scaffold: [date]
- First LLM generation: [date]
- First results table: [date]