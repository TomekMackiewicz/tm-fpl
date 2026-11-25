<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261125182448 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create fixtures table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE fixtures (id UUID NOT NULL, gameweek_id UUID DEFAULT NULL, home_club_id UUID DEFAULT NULL, away_club_id UUID DEFAULT NULL, match_date TIMESTAMP(0) WITH TIME ZONE NOT NULL, status VARCHAR(12) NOT NULL, home_goals INT DEFAULT NULL, away_goals INT DEFAULT NULL, PRIMARY KEY (id))');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE fixtures');
    }
}
