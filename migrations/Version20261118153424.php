<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261118153424 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE author (id INT AUTO_INCREMENT NOT NULL, last_name VARCHAR(50) NOT NULL, first_name VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE category (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE copy (id INT AUTO_INCREMENT NOT NULL, availability TINYINT NOT NULL, inventory_code VARCHAR(50) NOT NULL, id_work_piece_id INT NOT NULL, INDEX IDX_4DBABB82AF929491 (id_work_piece_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE loan (id INT AUTO_INCREMENT NOT NULL, loan_date DATETIME NOT NULL, return_date_programmed DATE NOT NULL, return_date_real DATE DEFAULT NULL, id_copy_id INT DEFAULT NULL, user_id INT DEFAULT NULL, INDEX IDX_C5D30D0376E88E02 (id_copy_id), INDEX IDX_C5D30D03A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, last_name VARCHAR(50) NOT NULL, first_name VARCHAR(50) NOT NULL, email VARCHAR(100) NOT NULL, password VARCHAR(255) NOT NULL, creation_date DATETIME NOT NULL, edit_date DATETIME NOT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE work_piece (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(100) NOT NULL, release_date DATE NOT NULL, work_type_id INT DEFAULT NULL, INDEX IDX_6C31700C108734B1 (work_type_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE work_piece_category (work_piece_id INT NOT NULL, category_id INT NOT NULL, INDEX IDX_13CA5FE211BA45F4 (work_piece_id), INDEX IDX_13CA5FE212469DE2 (category_id), PRIMARY KEY (work_piece_id, category_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE work_piece_author (work_piece_id INT NOT NULL, author_id INT NOT NULL, INDEX IDX_65AF817311BA45F4 (work_piece_id), INDEX IDX_65AF8173F675F31B (author_id), PRIMARY KEY (work_piece_id, author_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE work_type (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(100) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE copy ADD CONSTRAINT FK_4DBABB82AF929491 FOREIGN KEY (id_work_piece_id) REFERENCES work_piece (id)');
        $this->addSql('ALTER TABLE loan ADD CONSTRAINT FK_C5D30D0376E88E02 FOREIGN KEY (id_copy_id) REFERENCES copy (id)');
        $this->addSql('ALTER TABLE loan ADD CONSTRAINT FK_C5D30D03A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE work_piece ADD CONSTRAINT FK_6C31700C108734B1 FOREIGN KEY (work_type_id) REFERENCES work_type (id)');
        $this->addSql('ALTER TABLE work_piece_category ADD CONSTRAINT FK_13CA5FE211BA45F4 FOREIGN KEY (work_piece_id) REFERENCES work_piece (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE work_piece_category ADD CONSTRAINT FK_13CA5FE212469DE2 FOREIGN KEY (category_id) REFERENCES category (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE work_piece_author ADD CONSTRAINT FK_65AF817311BA45F4 FOREIGN KEY (work_piece_id) REFERENCES work_piece (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE work_piece_author ADD CONSTRAINT FK_65AF8173F675F31B FOREIGN KEY (author_id) REFERENCES author (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE copy DROP FOREIGN KEY FK_4DBABB82AF929491');
        $this->addSql('ALTER TABLE loan DROP FOREIGN KEY FK_C5D30D0376E88E02');
        $this->addSql('ALTER TABLE loan DROP FOREIGN KEY FK_C5D30D03A76ED395');
        $this->addSql('ALTER TABLE work_piece DROP FOREIGN KEY FK_6C31700C108734B1');
        $this->addSql('ALTER TABLE work_piece_category DROP FOREIGN KEY FK_13CA5FE211BA45F4');
        $this->addSql('ALTER TABLE work_piece_category DROP FOREIGN KEY FK_13CA5FE212469DE2');
        $this->addSql('ALTER TABLE work_piece_author DROP FOREIGN KEY FK_65AF817311BA45F4');
        $this->addSql('ALTER TABLE work_piece_author DROP FOREIGN KEY FK_65AF8173F675F31B');
        $this->addSql('DROP TABLE author');
        $this->addSql('DROP TABLE category');
        $this->addSql('DROP TABLE copy');
        $this->addSql('DROP TABLE loan');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE work_piece');
        $this->addSql('DROP TABLE work_piece_category');
        $this->addSql('DROP TABLE work_piece_author');
        $this->addSql('DROP TABLE work_type');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
