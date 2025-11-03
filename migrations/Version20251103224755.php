<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251103224755 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create skill table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE skill (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, image VARCHAR(255) NOT NULL, adrenaline INTEGER DEFAULT NULL, energy INTEGER DEFAULT NULL, activation DOUBLE PRECISION DEFAULT NULL, recharge INTEGER DEFAULT NULL, attribute VARCHAR(255) DEFAULT NULL, campaign VARCHAR(255) NOT NULL)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE skill');
    }
}
