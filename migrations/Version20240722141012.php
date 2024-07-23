<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240722141012 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('DROP TABLE country');
        $this->addSql('DROP TABLE profile_info');
        $this->addSql('DROP TABLE profile_persist');
        $this->addSql('DROP TABLE event');
        $this->addSql('DROP TABLE pool');
        $this->addSql('DROP TABLE image');
        $this->addSql('DROP TABLE profile_mobile');
        $this->addSql('DROP TABLE project');
        $this->addSql('DROP TABLE event_data');
        $this->addSql('DROP TABLE message');
        $this->addSql('DROP TABLE event_type');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP INDEX age ON profile');
        $this->addSql('DROP INDEX countryID ON profile');
        $this->addSql('DROP INDEX createTime ON profile');
        $this->addSql('DROP INDEX gender ON profile');
        $this->addSql('DROP INDEX height ON profile');
        $this->addSql('DROP INDEX hidden ON profile');
        $this->addSql('DROP INDEX imageID ON profile');
        $this->addSql('DROP INDEX orientation ON profile');
        $this->addSql('DROP INDEX plz ON profile');
        $this->addSql('DROP INDEX poolID ON profile');
        $this->addSql('DROP INDEX weight ON profile');
        $this->addSql('ALTER TABLE profile ADD profile_id INT AUTO_INCREMENT NOT NULL, ADD image_id INT DEFAULT NULL, ADD country_id SMALLINT DEFAULT NULL, ADD pool_id SMALLINT DEFAULT NULL, ADD create_time DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', DROP profileID, DROP createTime, DROP imageID, DROP countryID, DROP poolID, CHANGE name name VARCHAR(255) DEFAULT NULL, CHANGE age age SMALLINT DEFAULT NULL, CHANGE plz plz VARCHAR(255) DEFAULT NULL, CHANGE height height SMALLINT DEFAULT NULL, CHANGE weight weight SMALLINT DEFAULT NULL, CHANGE description description LONGTEXT DEFAULT NULL, CHANGE hidden hidden SMALLINT DEFAULT NULL, CHANGE gender gender VARCHAR(255) NOT NULL, CHANGE orientation orientation VARCHAR(255) DEFAULT NULL, DROP PRIMARY KEY, ADD PRIMARY KEY (profile_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE country (ID SMALLINT UNSIGNED AUTO_INCREMENT NOT NULL, code VARCHAR(5) CHARACTER SET utf8mb3 NOT NULL COLLATE `utf8mb3_general_ci`, PRIMARY KEY(ID)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_general_ci` ENGINE = MyISAM COMMENT = \'\' ');
        $this->addSql('CREATE TABLE profile_info (profileID INT UNSIGNED NOT NULL, copyFromID INT UNSIGNED DEFAULT 0 NOT NULL, info TEXT CHARACTER SET utf8mb3 NOT NULL COLLATE `utf8mb3_general_ci`, INDEX copyFromID (copyFromID), PRIMARY KEY(profileID)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_general_ci` ENGINE = MyISAM COMMENT = \'\' ');
        $this->addSql('CREATE TABLE profile_persist (persistID BIGINT UNSIGNED NOT NULL, profileID INT UNSIGNED NOT NULL, INDEX profileID (profileID), PRIMARY KEY(persistID)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_general_ci` ENGINE = MyISAM COMMENT = \'\' ');
        $this->addSql('CREATE TABLE event (eventID INT UNSIGNED AUTO_INCREMENT NOT NULL, createTime DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, event_typeID INT UNSIGNED NOT NULL, projectID TINYINT(1) NOT NULL, mobileID INT UNSIGNED NOT NULL, INDEX createTime (createTime), INDEX event_typeID (event_typeID), INDEX mobileID (mobileID), INDEX projectID (projectID), PRIMARY KEY(eventID)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_general_ci` ENGINE = MyISAM COMMENT = \'\' ');
        $this->addSql('CREATE TABLE pool (poolID SMALLINT UNSIGNED AUTO_INCREMENT NOT NULL, name VARCHAR(30) CHARACTER SET utf8mb3 NOT NULL COLLATE `utf8mb3_general_ci`, countryID TINYINT(1) NOT NULL, scheme VARCHAR(32) CHARACTER SET utf8mb3 NOT NULL COLLATE `utf8mb3_general_ci`, portal_domain VARCHAR(80) CHARACTER SET utf8mb3 NOT NULL COLLATE `utf8mb3_general_ci`, INDEX countryID (countryID), INDEX name (name), INDEX portal_domain (portal_domain), INDEX scheme (scheme), PRIMARY KEY(poolID)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_general_ci` ENGINE = MyISAM COMMENT = \'\' ');
        $this->addSql('CREATE TABLE image (imageID INT UNSIGNED AUTO_INCREMENT NOT NULL, name VARCHAR(32) CHARACTER SET utf8mb3 NOT NULL COLLATE `utf8mb3_general_ci`, profileID INT UNSIGNED NOT NULL, moderator TINYINT(1) DEFAULT 0 NOT NULL, fsk TINYINT(1) DEFAULT 16 NOT NULL, INDEX fsk (fsk), INDEX moderator (moderator), INDEX name (name), INDEX profileID (profileID), PRIMARY KEY(imageID)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_general_ci` ENGINE = MyISAM COMMENT = \'\' ');
        $this->addSql('CREATE TABLE profile_mobile (mobileID INT UNSIGNED NOT NULL, profileID INT UNSIGNED NOT NULL, INDEX mobileID (mobileID), INDEX profileID (profileID), UNIQUE INDEX unique_key (mobileID, profileID)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_general_ci` ENGINE = MyISAM COMMENT = \'\' ');
        $this->addSql('CREATE TABLE project (projectID TINYINT(1) NOT NULL, name VARCHAR(255) CHARACTER SET utf8mb3 NOT NULL COLLATE `utf8mb3_general_ci`, INDEX project_name (name), PRIMARY KEY(projectID)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_general_ci` ENGINE = MyISAM COMMENT = \'\' ');
        $this->addSql('CREATE TABLE event_data (eventID INT UNSIGNED NOT NULL, data TEXT CHARACTER SET utf8mb3 NOT NULL COLLATE `utf8mb3_general_ci`, PRIMARY KEY(eventID)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_general_ci` ENGINE = MyISAM COMMENT = \'\' ');
        $this->addSql('CREATE TABLE message (messageID INT UNSIGNED AUTO_INCREMENT NOT NULL, mobileID INT UNSIGNED NOT NULL, profileID INT UNSIGNED NOT NULL, `from` SMALLINT UNSIGNED NOT NULL, createTime DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, text TEXT CHARACTER SET utf8mb3 NOT NULL COLLATE `utf8mb3_general_ci`, `read` TINYINT(1) DEFAULT 0 NOT NULL, deleted TINYINT(1) DEFAULT 0 NOT NULL, smsgateID SMALLINT UNSIGNED NOT NULL, persistID BIGINT UNSIGNED DEFAULT 0 NOT NULL, INDEX createTime (createTime), INDEX deleted (deleted), INDEX `from` (`from`), INDEX mobileID (mobileID), INDEX persistID (persistID), INDEX profileID (profileID), INDEX `read` (`read`), INDEX smsgateID (smsgateID), PRIMARY KEY(messageID)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_general_ci` ENGINE = MyISAM COMMENT = \'\' ');
        $this->addSql('CREATE TABLE event_type (event_typeID TINYINT(1) NOT NULL, name VARCHAR(255) CHARACTER SET utf8mb3 NOT NULL COLLATE `utf8mb3_general_ci`, INDEX name (name), PRIMARY KEY(event_typeID)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_general_ci` ENGINE = MyISAM COMMENT = \'\' ');
        $this->addSql('CREATE TABLE user (ID SMALLINT UNSIGNED AUTO_INCREMENT NOT NULL, user VARCHAR(120) CHARACTER SET utf8mb3 NOT NULL COLLATE `utf8mb3_general_ci`, auth VARCHAR(120) CHARACTER SET utf8mb3 NOT NULL COLLATE `utf8mb3_general_ci`, fulladmin TINYINT(1) DEFAULT 0 NOT NULL, demo TINYINT(1) DEFAULT 0 NOT NULL, INDEX auth (auth), UNIQUE INDEX email (user), PRIMARY KEY(ID)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_general_ci` ENGINE = MyISAM COMMENT = \'\' ');
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('ALTER TABLE profile MODIFY profile_id INT NOT NULL');
        $this->addSql('DROP INDEX `PRIMARY` ON profile');
        $this->addSql('ALTER TABLE profile ADD profileID INT UNSIGNED AUTO_INCREMENT NOT NULL, ADD createTime DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, ADD imageID INT UNSIGNED NOT NULL, ADD countryID TINYINT(1) NOT NULL, ADD poolID SMALLINT UNSIGNED NOT NULL, DROP profile_id, DROP image_id, DROP country_id, DROP pool_id, DROP create_time, CHANGE name name VARCHAR(32) NOT NULL, CHANGE description description TEXT NOT NULL, CHANGE age age TINYINT(1) NOT NULL, CHANGE plz plz VARCHAR(32) NOT NULL, CHANGE height height TINYINT(1) NOT NULL, CHANGE weight weight TINYINT(1) NOT NULL, CHANGE hidden hidden TINYINT(1) DEFAULT 0 NOT NULL, CHANGE gender gender VARCHAR(1) DEFAULT \'M\' NOT NULL, CHANGE orientation orientation VARCHAR(1) DEFAULT \'F\' NOT NULL');
        $this->addSql('CREATE INDEX age ON profile (age)');
        $this->addSql('CREATE INDEX countryID ON profile (countryID)');
        $this->addSql('CREATE INDEX createTime ON profile (createTime)');
        $this->addSql('CREATE INDEX gender ON profile (gender)');
        $this->addSql('CREATE INDEX height ON profile (height)');
        $this->addSql('CREATE INDEX hidden ON profile (hidden)');
        $this->addSql('CREATE INDEX imageID ON profile (imageID)');
        $this->addSql('CREATE INDEX orientation ON profile (orientation)');
        $this->addSql('CREATE INDEX plz ON profile (plz)');
        $this->addSql('CREATE INDEX poolID ON profile (poolID)');
        $this->addSql('CREATE INDEX weight ON profile (weight)');
        $this->addSql('ALTER TABLE profile ADD PRIMARY KEY (profileID)');
    }
}
