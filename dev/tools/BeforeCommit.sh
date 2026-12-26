#!/usr/bin/env bash

set -e

cd "$(dirname "$0")/../../WebSite"

print_step() {
echo >&2
echo "=============================================================================" >&2
echo -e "\033[1m  $1\033[0m" >&2
echo "=============================================================================" >&2
}

print_step "1/9 : phpcbf"
vendor/bin/phpcbf --standard=../dev/phpcs.xml --runtime-set ignore_non_auto_fixable_on_exit 1 app || true

print_step "2/9 : phpcs"
vendor/bin/phpcs --standard=../dev/phpcs.xml app

print_step "3/9 : naming conventions"
php ../dev/test/CheckNaming.php --level=4

print_step "4/9 : phpstan"
vendor/bin/phpstan analyse -c ../dev/phpstan.neon

print_step "5/9 : checking unit tests"
php ../dev/test/CheckMissingTests.php

print_step "6/9 : phpunit"
vendor/bin/phpunit -c ../dev/phpunit.xml

print_step "7/9 : coding standards check"
php ../dev/test/CheckCodingStandards.php

print_step "8/9 : js cache busting check (|version)"
php ../dev/test/CheckJs.php

print_step "9/9 : typescript type-check and build"
make -C ../dev

echo >&2
echo "==================================================" >&2
echo "  🎉 All checks passed, ready for commit." >&2
echo "==================================================" >&2
echo >&2