<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260527161047 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE alumnos CHANGE direccion direccion VARCHAR(255) NOT NULL, CHANGE foto foto VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE coches CHANGE activo activo TINYINT NOT NULL');
        $this->addSql('ALTER TABLE compras_bonos CHANGE fecha_compra fecha_compra DATETIME NOT NULL');
        $this->addSql('ALTER TABLE profesores CHANGE activo activo TINYINT NOT NULL');
        $this->addSql('ALTER TABLE tarjetas CHANGE activa activa TINYINT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('ALTER TABLE alumnos CHANGE direccion direccion VARCHAR(255) DEFAULT \'NULL\', CHANGE foto foto VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE coches CHANGE activo activo TINYINT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE compras_bonos CHANGE fecha_compra fecha_compra DATETIME DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE profesores CHANGE activo activo TINYINT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE tarjetas CHANGE activa activa TINYINT DEFAULT 1 NOT NULL');
    }
}
