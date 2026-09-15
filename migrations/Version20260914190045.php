<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260914190045 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add expected_return_gw to players table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE players ADD expected_return_gw INT DEFAULT NULL');
        $this->addSql('ALTER INDEX idx_unique_three_columns RENAME TO idx_unique_players_first_name_last_name_club_id');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE players DROP expected_return_gw');
        $this->addSql('ALTER INDEX idx_unique_players_first_name_last_name_club_id RENAME TO idx_unique_three_columns');
    }
}
