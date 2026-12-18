# WORK IN PROGRESS

PlayerDto - PlayerListItemDto

# USEFUL COMMANDS

## COMMAND

php bin/console fantasy:player:register Erling Haaland 01a0635a-6774-75de-a559-23e47fe5589f FWD 15 Available 100

## PHPSTAN

vendor/bin/phpstan analyse

## DEPTRAC

vendor/bin/deptrac analyse

vendor/bin/deptrac debug:layer Admin_Infrastructure_Adapter
rm .deptrac.cache
vendor/bin/deptrac analyse --report-uncovered

## CS-FIXER

### Check without modify
vendor/bin/php-cs-fixer check
vendor/bin/php-cs-fixer fix --dry-run --diff
--verbose -vvv

### Auto code formatting in src/ and config/
vendor/bin/php-cs-fixer fix

## RECTOR

vendor/bin/rector process --dry-run

## POSTGRES

sudo service postgresql start
sudo service postgresql status
sudo -i -u postgres
psql

CREATE USER root WITH PASSWORD 'pass';
CREATE DATABASE fpl OWNER root;
GRANT ALL PRIVILEGES ON DATABASE fpl TO root;

\l
\c fpl
\dt
\d table_name

## MIGRATIONS

php bin/console make:migration

php bin/console doctrine:mapping:info

php bin/console doctrine:migrations:migrate

## XDEBUG

Fn+F5 to start debugging

## PHPUNIT

Run all tests:
php bin/phpunit

Run all tests in directory: 
php bin/phpunit tests/Players

Run single test:
php bin/phpunit tests/Players/SomeClass.php

With issues:
vendor/bin/phpunit --display-all-issues

With XDEBUG:
XDEBUG_TRIGGER=1 vendor/bin/phpunit

## NPM

Compile: npm run dev

## GIT

git push -u origin master

## SCHEDULER

bin/console messenger:consume scheduler_fixtures -vv