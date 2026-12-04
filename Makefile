# Auto-detect today's day if TODAY is not set
TODAY ?= $(shell date +%d | sed 's/^0*//')

today: cs-fix tests-today solve-today

cs-fix:
	vendor/bin/php-cs-fixer fix

tests-today:
	php -d memory_limit=4G vendor/bin/phpunit tests/Xmas2026/Day${TODAY}

debug-today:
	XDEBUG_MODE=debug \
	XDEBUG_SESSION=1 \
	PHP_IDE_CONFIG="serverName=AoC" \
	XDEBUG_CONFIG="client_host=localhost start_with_request=yes log=/tmp/xdebug.log" \
	php -d memory_limit=4G vendor/bin/phpunit tests/Xmas2026/Day${TODAY} --filter "BarcodeTest::testFindShortestPattern#1"

solve-today:
	php -d memory_limit=4G solve.php ${TODAY}
