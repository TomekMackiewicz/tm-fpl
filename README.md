
vendor/bin/phpstan analyse

vendor/bin/deptrac analyse

# Sprawdzenie bez modyfikacji plików
vendor/bin/php-cs-fixer check

# Automatyczne formatowanie kodu w src/ i config/
vendor/bin/php-cs-fixer fix

vendor/bin/rector process --dry-run