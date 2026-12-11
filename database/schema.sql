CREATE DATABASE IF NOT EXISTS newstech_midsem CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE newstech_midsem;

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS articles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  summary VARCHAR(500) NOT NULL,
  body MEDIUMTEXT NOT NULL,
  author_name VARCHAR(100) NOT NULL,
  image VARCHAR(255) NOT NULL,
  image_alt VARCHAR(250) NOT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'draft',
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  published_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_articles_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
  INDEX idx_articles_publication (status,published_at),
  FULLTEXT INDEX idx_articles_search (title,summary,body)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO categories (name,slug) VALUES
('Artificial Intelligence','artificial-intelligence'),
('Cybersecurity','cybersecurity'),
('Gadgets','gadgets'),
('Health Tech','health-tech'),
('Science','science'),
('Technology','technology');

INSERT IGNORE INTO articles (category_id,title,summary,body,author_name,image,image_alt,status,is_featured,published_at)
SELECT c.id,'Small AI models are changing how devices work','A new wave of compact artificial intelligence is moving useful tools directly onto phones, laptops, and other everyday devices.','Smaller AI systems can run on hardware that people already own. That can make common tasks faster and reduce the amount of personal information sent to remote servers.\n\nThe approach also brings trade-offs. Compact models have less memory and may be less capable than large systems hosted in data centers. Product teams need to explain where on-device processing helps and where it falls short.','Newstech Desk','article-artificial-intelligence.jpg','A glowing abstract network representing artificial intelligence','published',1,NOW() FROM categories c WHERE c.slug='artificial-intelligence';
INSERT IGNORE INTO articles (category_id,title,summary,body,author_name,image,image_alt,status,is_featured,published_at)
SELECT c.id,'Passkeys gain ground as a safer sign-in option','More services are offering passkeys, which let people sign in with a device screen lock instead of a reusable password.','A passkey is stored by a device or password manager and uses public-key cryptography to prove a sign-in. The service keeps a public key, while the private key stays with the account holder.\n\nThe method can reduce risks from phishing and reused passwords. Recovery still matters: people should know how their provider restores access when a phone or computer is lost.','Newstech Desk','article-cybersecurity.jpg','Digital lock and network imagery representing cybersecurity','published',0,NOW() FROM categories c WHERE c.slug='cybersecurity';
INSERT IGNORE INTO articles (category_id,title,summary,body,author_name,image,image_alt,status,is_featured,published_at)
SELECT c.id,'Repairable laptops put longer product life in focus','A growing group of computer makers is designing laptops with replaceable parts and clearer repair guides.','Repair-friendly designs can extend the useful life of a computer and make routine fixes less expensive. Modular ports, batteries, keyboards, and storage help owners replace the part that failed instead of the whole device.\n\nThe practical test is availability. Replacement parts, fair pricing, and access to instructions all affect whether a product is truly repairable.','Newstech Desk','article-gadgets.jpg','Modern laptop hardware arranged for repair and upgrade','published',0,NOW() FROM categories c WHERE c.slug='gadgets';
INSERT IGNORE INTO articles (category_id,title,summary,body,author_name,image,image_alt,status,is_featured,published_at)
SELECT c.id,'Wearable sensors offer a closer look at daily health','New consumer devices are combining movement, sleep, and heart-rate signals to give users a broader view of everyday patterns.','Wearables can help people notice changes over time, but readings are estimates and can vary with fit, motion, and the sensor used. They are most useful when the limits are clear and a person can decide which information to share.\n\nHealth technology should support a conversation with a qualified clinician rather than replace diagnosis or care.','Newstech Desk','article-health-tech.jpg','A wearable health sensor displaying a heart-rate reading','published',0,NOW() FROM categories c WHERE c.slug='health-tech';
INSERT IGNORE INTO articles (category_id,title,summary,body,author_name,image,image_alt,status,is_featured,published_at)
SELECT c.id,'Ocean observatories map changes beneath the waves','Researchers are connecting sensors, research vessels, and satellite data to follow conditions in the ocean over time.','A network of ocean instruments can record temperature, salinity, currents, and sound. Joined with observations from ships and satellites, those records help scientists study coastal ecosystems and long-term change.\n\nKeeping the network useful takes careful calibration and data sharing. Open, well-described measurements allow other research teams to compare findings across regions.','Newstech Desk','article-science.jpg','Ocean and scientific observation equipment beneath the surface','published',0,NOW() FROM categories c WHERE c.slug='science';
INSERT IGNORE INTO articles (category_id,title,summary,body,author_name,image,image_alt,status,is_featured,published_at)
SELECT c.id,'Community broadband projects connect more neighborhoods','Local partnerships are testing practical ways to bring reliable high-speed internet to underserved communities.','Community networks may combine fiber, fixed wireless, public infrastructure, and local support. Their designs depend on geography, funding, and the skills available to maintain the network.\n\nLong-term success is about more than reaching a home. Affordable plans, accessible devices, and digital skills help turn a connection into a useful service.','Newstech Desk','article-technology.jpg','Fiber-optic cables illustrating broadband connectivity','published',0,NOW() FROM categories c WHERE c.slug='technology';
