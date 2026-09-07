
# TODO

Zabezpieczyć w bazie unikalność gracza
PlayerIsUniqueSpecificationInterface -> czy interfejs potrzebny?
Availability enum

Query/Command
- UpdatePlayerAvailabilityStatus - kontuzjowany, chory, zawieszony, dostępny
- SetInjuryChancePercentage (25, 50, 75)
- ChangePlayerPosition
- UpdatePlayerPerformanceForGameweek - minuty, gole itd do wyliczania punktów - to tu?
- TransferPlayerToAnotherClub

# TODO LATER

Logika zmiany ceny
Purchase / Current / Selling Price

# COMMAND

php bin/console fantasy:player:register Erling Haaland 01a0635a-6774-75de-a559-23e47fe5589f FWD 15 Available 100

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

# Register player

curl -X POST http://localhost:8000/api/players \
  -H "Content-Type: application/json" \
  -d '{"firstName": "Erling", "lastName": "Haaland", "position": "FWD", "initialPrice": 14.0, "clubId": "MCI", "availabilityStatus": "Available", "chanceOfPlaying": 75}'