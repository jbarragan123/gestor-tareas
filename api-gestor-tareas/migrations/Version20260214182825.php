<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260214182825 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE usuario (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(255) NOT NULL, email VARCHAR(191) NOT NULL, fecha_creacion DATETIME NOT NULL, UNIQUE INDEX UNIQ_2265B05DE7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE usuario_proyecto (id INT AUTO_INCREMENT NOT NULL, tarifa_por_hora NUMERIC(10, 2) NOT NULL, fecha_asignacion DATETIME NOT NULL, usuario_id INT NOT NULL, proyecto_id INT NOT NULL, INDEX IDX_8713F020DB38439E (usuario_id), INDEX IDX_8713F020F625D1BA (proyecto_id), UNIQUE INDEX usuario_proyecto_unique (usuario_id, proyecto_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE usuario_proyecto ADD CONSTRAINT FK_8713F020DB38439E FOREIGN KEY (usuario_id) REFERENCES usuario (id)');
        $this->addSql('ALTER TABLE usuario_proyecto ADD CONSTRAINT FK_8713F020F625D1BA FOREIGN KEY (proyecto_id) REFERENCES proyecto (id)');
        $this->addSql('ALTER TABLE tarea ADD CONSTRAINT FK_3CA05366DB38439E FOREIGN KEY (usuario_id) REFERENCES usuario (id)');
        $this->addSql('ALTER TABLE tarea ADD CONSTRAINT FK_3CA05366F625D1BA FOREIGN KEY (proyecto_id) REFERENCES proyecto (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE usuario_proyecto DROP FOREIGN KEY FK_8713F020DB38439E');
        $this->addSql('ALTER TABLE usuario_proyecto DROP FOREIGN KEY FK_8713F020F625D1BA');
        $this->addSql('DROP TABLE usuario');
        $this->addSql('DROP TABLE usuario_proyecto');
        $this->addSql('ALTER TABLE tarea DROP FOREIGN KEY FK_3CA05366DB38439E');
        $this->addSql('ALTER TABLE tarea DROP FOREIGN KEY FK_3CA05366F625D1BA');
    }
}
