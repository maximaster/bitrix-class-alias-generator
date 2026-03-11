qa: prettier-check phpstan-check

phpstan-check:
    phpstan analyse

prettier-check:
    prettier --check .

prettier-fix:
    prettier --write .
