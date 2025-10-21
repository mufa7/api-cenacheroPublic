<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250821123400 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE author (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, description LONGTEXT DEFAULT NULL, photo_url VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE category (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_64C19C1989D9B62 (slug), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE comment (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, publication_id INT NOT NULL, content LONGTEXT NOT NULL, created_at DATETIME NOT NULL, INDEX IDX_9474526CA76ED395 (user_id), INDEX IDX_9474526C38B217A7 (publication_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE maquetacion (id INT AUTO_INCREMENT NOT NULL, category_id INT DEFAULT NULL, uploaded_by_id INT NOT NULL, name VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, pdf_url VARCHAR(255) NOT NULL, uploaded_at DATETIME NOT NULL, type VARCHAR(50) NOT NULL, INDEX IDX_61FACE212469DE2 (category_id), INDEX IDX_61FACE2A2B28FE8 (uploaded_by_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE newsletter_subscription (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, category_id INT NOT NULL, subscribed_at DATETIME NOT NULL, INDEX IDX_A82B55ADA76ED395 (user_id), INDEX IDX_A82B55AD12469DE2 (category_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE password_reset_token (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, token VARCHAR(255) NOT NULL, expires_at DATETIME NOT NULL, used TINYINT(1) NOT NULL, created_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_6B7BA4B65F37A13B (token), INDEX IDX_6B7BA4B6A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE publication (id INT AUTO_INCREMENT NOT NULL, author_id INT NOT NULL, category_id INT NOT NULL, title VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, visibility VARCHAR(50) NOT NULL,  created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', category VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_AF3C6779989D9B62 (slug), INDEX IDX_AF3C6779F675F31B (author_id), INDEX IDX_AF3C677912469DE2 (category_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE publication_academica (id INT NOT NULL, descripcion_interna LONGTEXT NOT NULL, texto_inicial LONGTEXT NOT NULL, texto1 LONGTEXT NOT NULL, texto2 LONGTEXT NOT NULL, texto3 LONGTEXT NOT NULL, texto4 LONGTEXT NOT NULL, texto5 LONGTEXT NOT NULL, imagen1 VARCHAR(255) DEFAULT NULL, imagen2 VARCHAR(255) DEFAULT NULL, imagen3 VARCHAR(255) DEFAULT NULL, imagen4 VARCHAR(255) DEFAULT NULL, imagen5 VARCHAR(255) DEFAULT NULL, video_exclusivo_url VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE publication_artistica (id INT NOT NULL, descripcion_interna LONGTEXT NOT NULL, texto_inicial LONGTEXT NOT NULL, texto1 LONGTEXT NOT NULL, imagen1 VARCHAR(255) DEFAULT NULL, video_exclusivo_url VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE publication_documental (id INT NOT NULL, descripcion_interna LONGTEXT NOT NULL, texto_inicial LONGTEXT NOT NULL, texto1 LONGTEXT NOT NULL, imagen1 VARCHAR(255) DEFAULT NULL, video_exclusivo_url VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE publication_opinion (id INT NOT NULL, descripcion_interna LONGTEXT NOT NULL, texto_inicial LONGTEXT NOT NULL, texto1 LONGTEXT NOT NULL, texto2 LONGTEXT NOT NULL, texto3 LONGTEXT NOT NULL, imagen1 VARCHAR(255) DEFAULT NULL, imagen2 VARCHAR(255) DEFAULT NULL, imagen3 VARCHAR(255) DEFAULT NULL, video_exclusivo_url VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE refresh_tokens (refresh_token VARCHAR(255) NOT NULL, username VARCHAR(180) NOT NULL, valid DATETIME NOT NULL, PRIMARY KEY(refresh_token)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE subscription_plan (id INT AUTO_INCREMENT NOT NULL, category_id INT DEFAULT NULL, name VARCHAR(100) NOT NULL, price NUMERIC(10, 2) NOT NULL, discount_percent INT NOT NULL, subscription_interval VARCHAR(20) NOT NULL, description LONGTEXT DEFAULT NULL, type VARCHAR(30) NOT NULL, duration_in_days INT DEFAULT NULL, is_active TINYINT(1) NOT NULL, INDEX IDX_EA664B6312469DE2 (category_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, username VARCHAR(100) DEFAULT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, roles JSON NOT NULL, is_active TINYINT(1) NOT NULL, token_version INT NOT NULL, last_login DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user_subscription (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, plan_id INT NOT NULL, started_at DATETIME NOT NULL, expires_at DATETIME DEFAULT NULL, status VARCHAR(50) NOT NULL, INDEX IDX_230A18D1A76ED395 (user_id), INDEX IDX_230A18D1E899029B (plan_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE video (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, youtube_url LONGTEXT NOT NULL, description LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE comment ADD CONSTRAINT FK_9474526CA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE comment ADD CONSTRAINT FK_9474526C38B217A7 FOREIGN KEY (publication_id) REFERENCES publication (id)');
        $this->addSql('ALTER TABLE maquetacion ADD CONSTRAINT FK_61FACE212469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('ALTER TABLE maquetacion ADD CONSTRAINT FK_61FACE2A2B28FE8 FOREIGN KEY (uploaded_by_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE newsletter_subscription ADD CONSTRAINT FK_A82B55ADA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE newsletter_subscription ADD CONSTRAINT FK_A82B55AD12469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('ALTER TABLE password_reset_token ADD CONSTRAINT FK_6B7BA4B6A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE publication ADD CONSTRAINT FK_AF3C6779F675F31B FOREIGN KEY (author_id) REFERENCES author (id)');
        $this->addSql('ALTER TABLE publication ADD CONSTRAINT FK_AF3C677912469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('ALTER TABLE publication_academica ADD CONSTRAINT FK_FA6F647DBF396750 FOREIGN KEY (id) REFERENCES publication (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE publication_artistica ADD CONSTRAINT FK_1B78F48BF396750 FOREIGN KEY (id) REFERENCES publication (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE publication_documental ADD CONSTRAINT FK_63444CACBF396750 FOREIGN KEY (id) REFERENCES publication (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE publication_opinion ADD CONSTRAINT FK_A38B661BBF396750 FOREIGN KEY (id) REFERENCES publication (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE subscription_plan ADD CONSTRAINT FK_EA664B6312469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('ALTER TABLE user_subscription ADD CONSTRAINT FK_230A18D1A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE user_subscription ADD CONSTRAINT FK_230A18D1E899029B FOREIGN KEY (plan_id) REFERENCES subscription_plan (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE comment DROP FOREIGN KEY FK_9474526CA76ED395');
        $this->addSql('ALTER TABLE comment DROP FOREIGN KEY FK_9474526C38B217A7');
        $this->addSql('ALTER TABLE maquetacion DROP FOREIGN KEY FK_61FACE212469DE2');
        $this->addSql('ALTER TABLE maquetacion DROP FOREIGN KEY FK_61FACE2A2B28FE8');
        $this->addSql('ALTER TABLE newsletter_subscription DROP FOREIGN KEY FK_A82B55ADA76ED395');
        $this->addSql('ALTER TABLE newsletter_subscription DROP FOREIGN KEY FK_A82B55AD12469DE2');
        $this->addSql('ALTER TABLE password_reset_token DROP FOREIGN KEY FK_6B7BA4B6A76ED395');
        $this->addSql('ALTER TABLE publication DROP FOREIGN KEY FK_AF3C6779F675F31B');
        $this->addSql('ALTER TABLE publication DROP FOREIGN KEY FK_AF3C677912469DE2');
        $this->addSql('ALTER TABLE publication_academica DROP FOREIGN KEY FK_FA6F647DBF396750');
        $this->addSql('ALTER TABLE publication_artistica DROP FOREIGN KEY FK_1B78F48BF396750');
        $this->addSql('ALTER TABLE publication_documental DROP FOREIGN KEY FK_63444CACBF396750');
        $this->addSql('ALTER TABLE publication_opinion DROP FOREIGN KEY FK_A38B661BBF396750');
        $this->addSql('ALTER TABLE subscription_plan DROP FOREIGN KEY FK_EA664B6312469DE2');
        $this->addSql('ALTER TABLE user_subscription DROP FOREIGN KEY FK_230A18D1A76ED395');
        $this->addSql('ALTER TABLE user_subscription DROP FOREIGN KEY FK_230A18D1E899029B');
        $this->addSql('DROP TABLE author');
        $this->addSql('DROP TABLE category');
        $this->addSql('DROP TABLE comment');
        $this->addSql('DROP TABLE maquetacion');
        $this->addSql('DROP TABLE newsletter_subscription');
        $this->addSql('DROP TABLE password_reset_token');
        $this->addSql('DROP TABLE publication');
        $this->addSql('DROP TABLE publication_academica');
        $this->addSql('DROP TABLE publication_artistica');
        $this->addSql('DROP TABLE publication_documental');
        $this->addSql('DROP TABLE publication_opinion');
        $this->addSql('DROP TABLE refresh_tokens');
        $this->addSql('DROP TABLE subscription_plan');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE user_subscription');
        $this->addSql('DROP TABLE video');
    }
}
