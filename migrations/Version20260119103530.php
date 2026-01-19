<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Sylius\Bundle\CoreBundle\Doctrine\Migrations\AbstractMigration;

final class Version20260119103530 extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE waaz_hero_block_image (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(255) DEFAULT NULL, path VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET UTF8 COLLATE UTF8_unicode_ci ENGINE = InnoDB');
        $this->addSql('ALTER TABLE waaz_hero_block ADD image_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE waaz_hero_block ADD CONSTRAINT FK_WAAZ_HERO_BLOCK_IMAGE FOREIGN KEY (image_id) REFERENCES waaz_hero_block_image (id) ON DELETE CASCADE');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_WAAZ_HERO_BLOCK_IMAGE ON waaz_hero_block (image_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE waaz_hero_block DROP FOREIGN KEY FK_WAAZ_HERO_BLOCK_IMAGE');
        $this->addSql('DROP INDEX UNIQ_WAAZ_HERO_BLOCK_IMAGE ON waaz_hero_block');
        $this->addSql('ALTER TABLE waaz_hero_block DROP image_id');
        $this->addSql('DROP TABLE waaz_hero_block_image');
    }
}
