
# TODO

testy:
agregat Player
src/Players/Application/Query/GetPlayerList/GetPlayerListHandler.php
src/Admin/Infrastructure/Adapter/PlayersModuleAdapter.php
src/Security/Domain/Aggregate/User.php
src/Security/EmailVerifier.php
ChangePlayerClubHandler
DeletePlayerHandler
PlayerPriceTransformer
/home/tomek/fpl/src/Players/Application/Query/GetPlayer/GetPlayerHandler.php
/home/tomek/fpl/src/Admin/Application/Query/GetPlayer/GetPlayerHandler.php
/home/tomek/fpl/src/Admin/Application/Command/EditPlayer/EditPlayerHandler.php
/home/tomek/fpl/src/Players/Application/Command/EditPlayer/EditPlayerHandler.php
/home/tomek/fpl/src/Players/Domain/Specification/EditPlayerSpecificationChainInterface.php
/home/tomek/fpl/src/Admin/Application/Command/DeletePlayer/DeletePlayerHandler.php

Forgot password
Delete player

Query/Command
- UpdatePlayerPerformanceForGameweek - minuty, gole itd do wyliczania punktów - to tu?

# TODO LATER

Logika zmiany ceny
Purchase / Current / Selling Price

# COMMAND

php bin/console fantasy:player:register Erling Haaland 01a0635a-6774-75de-a559-23e47fe5589f FWD 15 Available 100

# PHPSTAN

vendor/bin/phpstan analyse

# DEPTRAC

vendor/bin/deptrac analyse

vendor/bin/deptrac debug:layer Admin_Infrastructure_Adapter
rm .deptrac.cache
vendor/bin/deptrac analyse --report-uncovered

# CS-FIXER

# Sprawdzenie bez modyfikacji plików
vendor/bin/php-cs-fixer check
vendor/bin/php-cs-fixer fix --dry-run --diff
--verbose -vvv

# Automatyczne formatowanie kodu w src/ i config/
vendor/bin/php-cs-fixer fix

# RECTOR

vendor/bin/rector process --dry-run

# POSTGRES

sudo service postgresql start
sudo service postgresql status
sudo -i -u postgres
psql

CREATE USER tomek WITH PASSWORD 'tompo';
CREATE DATABASE fpl OWNER tomek;
GRANT ALL PRIVILEGES ON DATABASE fpl TO tomek;

\l
\c fpl
\dt
\d nazwa_tabeli

# MIGRATIONS

php bin/console make:migration

php bin/console doctrine:mapping:info

php bin/console doctrine:migrations:migrate

# XDEBUG

Fn+F5 to start debugging

# PHPUNIT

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

# NPM

Compile: npm run dev
