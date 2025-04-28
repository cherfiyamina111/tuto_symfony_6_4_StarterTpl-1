<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250420142605 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animal ADD race VARCHAR(100) DEFAULT NULL, ADD age INT DEFAULT NULL, ADD sexe VARCHAR(10) DEFAULT NULL, ADD espece VARCHAR(50) DEFAULT NULL, ADD taille VARCHAR(20) DEFAULT NULL, ADD poids DOUBLE PRECISION DEFAULT NULL, ADD couleur VARCHAR(50) DEFAULT NULL, ADD sterilise TINYINT(1) DEFAULT NULL, ADD vaccine TINYINT(1) DEFAULT NULL, ADD identifie TINYINT(1) DEFAULT NULL, ADD carnet_sante TINYINT(1) DEFAULT NULL, ADD antecedents LONGTEXT DEFAULT NULL, ADD caractere LONGTEXT DEFAULT NULL, ADD sociable_animaux TINYINT(1) DEFAULT NULL, ADD sociable_enfants TINYINT(1) DEFAULT NULL, ADD habitudes LONGTEXT DEFAULT NULL, ADD lieu VARCHAR(100) DEFAULT NULL, ADD ville VARCHAR(100) DEFAULT NULL, ADD environnement VARCHAR(100) DEFAULT NULL, ADD frais_adoption DOUBLE PRECISION DEFAULT NULL, ADD date_arrivee DATETIME DEFAULT NULL, ADD date_publication DATETIME DEFAULT NULL, ADD statut VARCHAR(50) DEFAULT NULL, CHANGE nom nom VARCHAR(100) NOT NULL, CHANGE description description LONGTEXT DEFAULT NULL, CHANGE image image VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animal DROP race, DROP age, DROP sexe, DROP espece, DROP taille, DROP poids, DROP couleur, DROP sterilise, DROP vaccine, DROP identifie, DROP carnet_sante, DROP antecedents, DROP caractere, DROP sociable_animaux, DROP sociable_enfants, DROP habitudes, DROP lieu, DROP ville, DROP environnement, DROP frais_adoption, DROP date_arrivee, DROP date_publication, DROP statut, CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE description description LONGTEXT NOT NULL, CHANGE image image VARCHAR(255) NOT NULL');
    }
}
