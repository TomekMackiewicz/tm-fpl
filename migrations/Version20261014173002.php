<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261014173002 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create clubs table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE clubs (full_name VARCHAR(255) NOT NULL, short_name VARCHAR(255) NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX idx_unique_clubs_fullname ON clubs (full_name)');
        $this->addSql('CREATE UNIQUE INDEX idx_unique_clubs_shortname ON clubs (short_name)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE clubs');
    }
}
