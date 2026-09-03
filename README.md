
# TODO

Fpl > Fantasy

Player:
Dodać AvailabilityStatus 
w katalogu src/PlayerCatalog/Domain/ValueObject/AvailabilityStatus.php
0%, 25%, 50%, 75% lub 100%


Specyfikacje:
- inicjalna cena piłkarza - widełki
- pozycja enum
- piłkarz nie może być dostępny jeśli czerwona kartka

Query/Command
- UpdatePlayerAvailabilityStatus - kontuzjowany, chory, zawieszony, dostępny
- SetInjuryChancePercentage (25, 50, 75)
- ChangePlayerPosition
- UpdatePlayerPerformanceForGameweek - minuty, gole itd do wyliczania punktów
- TransferPlayerToAnotherClub

# TODO LATER

Logika zmiany ceny
Purchase / Current / Selling Price

# COMMAND

php bin/console fantasy:player:register Erling Haaland 01a0635a-6774-75de-a559-23e47fe5589f FWD 15

# PHPSTAN

vendor/bin/phpstan analyse

# DEPTRAC

vendor/bin/deptrac analyse

# CS-FIXER

# Sprawdzenie bez modyfikacji plików
vendor/bin/php-cs-fixer check
vendor/bin/php-cs-fixer fix --dry-run --diff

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