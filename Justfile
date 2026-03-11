qa: prettier-check phpstan-check test

phpstan-check:
    phpstan analyse

prettier-check:
    prettier --check .

prettier-fix:
    prettier --write .

test:
    phpunit
