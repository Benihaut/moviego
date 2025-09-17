<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250606095938 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE demander (id INT AUTO_INCREMENT NOT NULL, id_artiste_id INT DEFAULT NULL, id_clip_id INT NOT NULL, INDEX IDX_CA933C2D8458D893 (id_artiste_id), INDEX IDX_CA933C2DE08446D5 (id_clip_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE demander ADD CONSTRAINT FK_CA933C2D8458D893 FOREIGN KEY (id_artiste_id) REFERENCES artiste (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE demander ADD CONSTRAINT FK_CA933C2DE08446D5 FOREIGN KEY (id_clip_id) REFERENCES clip (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE demander DROP FOREIGN KEY FK_CA933C2D8458D893
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE demander DROP FOREIGN KEY FK_CA933C2DE08446D5
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE demander
        SQL);
    }
}
