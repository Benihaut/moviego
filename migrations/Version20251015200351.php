<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251015200351 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE artiste DROP FOREIGN KEY FK_9C07354FC6EE5C49
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_9C07354FC6EE5C49 ON artiste
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE artiste CHANGE id_utilisateur_id utilisateur_id INT NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE artiste ADD CONSTRAINT FK_9C07354FFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_9C07354FFB88E14F ON artiste (utilisateur_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE realisateur DROP FOREIGN KEY FK_47933EFEC6EE5C49
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_47933EFEC6EE5C49 ON realisateur
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE realisateur CHANGE id_utilisateur_id utilisateur_id INT NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE realisateur ADD CONSTRAINT FK_47933EFEFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_47933EFEFB88E14F ON realisateur (utilisateur_id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE artiste DROP FOREIGN KEY FK_9C07354FFB88E14F
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_9C07354FFB88E14F ON artiste
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE artiste CHANGE utilisateur_id id_utilisateur_id INT NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE artiste ADD CONSTRAINT FK_9C07354FC6EE5C49 FOREIGN KEY (id_utilisateur_id) REFERENCES utilisateur (id) ON UPDATE NO ACTION ON DELETE NO ACTION
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_9C07354FC6EE5C49 ON artiste (id_utilisateur_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE realisateur DROP FOREIGN KEY FK_47933EFEFB88E14F
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_47933EFEFB88E14F ON realisateur
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE realisateur CHANGE utilisateur_id id_utilisateur_id INT NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE realisateur ADD CONSTRAINT FK_47933EFEC6EE5C49 FOREIGN KEY (id_utilisateur_id) REFERENCES utilisateur (id) ON UPDATE NO ACTION ON DELETE NO ACTION
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_47933EFEC6EE5C49 ON realisateur (id_utilisateur_id)
        SQL);
    }
}
