# vim: set tabstop=8 softtabstop=8 noexpandtab:

install:
	@composer install
	$(MAKE) init

update:
	@composer update
	$(MAKE) init

init:
	$(MAKE) db
	@php bin/console assets:install --symlink --relative
	$(MAKE) clear

generate-keys:
	@rm -Rf .rnd
	@rm -Rf var/jwt/*.pem
	@openssl genrsa -passout pass:null -out var/jwt/private.pem -aes256 4096
	@openssl rsa -passin pass:null -pubout -in var/jwt/private.pem -out var/jwt/public.pem

clear:
	@php bin/console cache:clear --env=dev --no-debug
	@php bin/console cache:clear --env=prod --no-debug
	@php bin/console doctrine:cache:clear-metadata --no-debug
	@php bin/console doctrine:cache:clear-query --no-debug
	@php bin/console doctrine:cache:clear-result --no-debug

db:
	@php bin/console doctrine:database:drop --if-exists --force
	@php bin/console doctrine:database:create --if-not-exists
	@php bin/console doctrine:schema:update -f

cs:
	# Running PHP-CS-Fixer
	@php vendor/bin/php-cs-fixer fix

swagger:
	@php bin/console api:swagger:export > var/api/swagger.json

lint:
	# Linting Twig files
	@php bin/console lint:twig src/
	# Linting YAML files
	@php bin/console lint:yaml src/

analyse:
	@php vendor/bin/phpstan analyse src -l 2 || true

test: export SYMFONY_DEPRECATIONS_HELPER := weak_vendors
test: export SYMFONY_ENV := test
test: init
	@php vendor/bin/phpunit -v
	@php vendor/bin/behat

behat: export SYMFONY_DEPRECATIONS_HELPER := weak_vendors
behat: export SYMFONY_ENV := test
behat: clear
	@php vendor/bin/behat

phpunit: export SYMFONY_DEPRECATIONS_HELPER := weak_vendors
phpunit: export SYMFONY_ENV := test
phpunit: init
	@php vendor/bin/phpunit -v

test-coverage: export SYMFONY_DEPRECATIONS_HELPER := weak_vendors
test-coverage: export SYMFONY_ENV := test
test-coverage: init
	@php vendor/bin/phpunit -v --coverage-clover clover-coverage.xml --coverage-html coverage_html --log-junit coverage_html/junit.xml
