<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260902203910 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE players (club_id UUID NOT NULL, position VARCHAR(3) NOT NULL, id UUID NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, display_name VARCHAR(150) NOT NULL, price_in_tenths INT NOT NULL, availability_status VARCHAR(30) NOT NULL, chance_of_playing INT NOT NULL, availability_description VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('COMMENT ON COLUMN players.position IS \'Position (GK, DEF, MID, FWD)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE players');
    }
}
