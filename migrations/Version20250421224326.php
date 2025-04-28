<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250421224326 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE adoption_request ADD user_id INT DEFAULT NULL, ADD created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE nom nom VARCHAR(100) NOT NULL, CHANGE email email VARCHAR(180) NOT NULL, CHANGE telephone telephone VARCHAR(20) NOT NULL, CHANGE message message LONGTEXT NOT NULL, CHANGE prenom prenom VARCHAR(100) NOT NULL');
        $this->addSql('ALTER TABLE adoption_request ADD CONSTRAINT FK_410896EEA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_410896EEA76ED395 ON adoption_request (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE adoption_request DROP FOREIGN KEY FK_410896EEA76ED395');
        $this->addSql('DROP INDEX IDX_410896EEA76ED395 ON adoption_request');
        $this->addSql('ALTER TABLE adoption_request DROP user_id, DROP created_at, CHANGE prenom prenom VARCHAR(100) DEFAULT NULL, CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE email email VARCHAR(255) NOT NULL, CHANGE telephone telephone VARCHAR(255) NOT NULL, CHANGE message message VARCHAR(255) NOT NULL');
    }
}
