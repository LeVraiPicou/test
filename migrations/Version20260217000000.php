<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260217000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create employee table for vacation feature';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE TABLE employee (
                id SERIAL PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                vacation_days INT NOT NULL DEFAULT 0,
                on_vacation BOOLEAN NOT NULL DEFAULT false
            )
        SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE employee');
    }
}
