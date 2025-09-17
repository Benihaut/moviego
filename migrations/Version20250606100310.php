<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250606100310 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE recevoir (id INT AUTO_INCREMENT NOT NULL, id_artiste_id INT NOT NULL, id_proposition_id INT NOT NULL, INDEX IDX_8A801CAC8458D893 (id_artiste_id), INDEX IDX_8A801CAC30DFD298 (id_proposition_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE recevoir ADD CONSTRAINT FK_8A801CAC8458D893 FOREIGN KEY (id_artiste_id) REFERENCES artiste (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE recevoir ADD CONSTRAINT FK_8A801CAC30DFD298 FOREIGN KEY (id_proposition_id) REFERENCES proposition (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE recevoir DROP FOREIGN KEY FK_8A801CAC8458D893
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE recevoir DROP FOREIGN KEY FK_8A801CAC30DFD298
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE recevoir
        SQL);
    }
}
