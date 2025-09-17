<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250606095234 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE realiser (id INT AUTO_INCREMENT NOT NULL, id_realisateur_id INT NOT NULL, id_clip_id INT NOT NULL, INDEX IDX_7BAB8D07CCBEFF28 (id_realisateur_id), INDEX IDX_7BAB8D07E08446D5 (id_clip_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE realiser ADD CONSTRAINT FK_7BAB8D07CCBEFF28 FOREIGN KEY (id_realisateur_id) REFERENCES realisateur (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE realiser ADD CONSTRAINT FK_7BAB8D07E08446D5 FOREIGN KEY (id_clip_id) REFERENCES clip (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE realiser DROP FOREIGN KEY FK_7BAB8D07CCBEFF28
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE realiser DROP FOREIGN KEY FK_7BAB8D07E08446D5
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE realiser
        SQL);
    }
}
