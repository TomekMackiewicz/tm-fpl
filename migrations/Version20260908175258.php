<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260908175258 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Unique index on player';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE UNIQUE INDEX idx_unique_players_first_name_last_name_club_id ON players (first_name, last_name, club_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX idx_unique_players_first_name_last_name_club_id');
    }
}
