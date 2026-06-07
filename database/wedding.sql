CREATE TABLE `packages` (
  `id`            INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `name`          VARCHAR(150)    NOT NULL,
  `slug`          VARCHAR(150)    NOT NULL UNIQUE,
  `description`   TEXT,
  `price_from`    DECIMAL(10,2)   NOT NULL DEFAULT 0,
  `price_to`      DECIMAL(10,2)   NOT NULL DEFAULT 0,
  `currency`      VARCHAR(10)     NOT NULL DEFAULT 'EGP',
  `duration_hours` TINYINT UNSIGNED NOT NULL DEFAULT 6,
  `capacity_min`  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `capacity_max`  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `is_featured`   TINYINT(1)      NOT NULL DEFAULT 0,
  `is_active`     TINYINT(1)      NOT NULL DEFAULT 1,
  `sort_order`    SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `created_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);

CREATE TABLE `package_features` (
  `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `package_id`   INT UNSIGNED  NOT NULL,
  `feature`      VARCHAR(200)  NOT NULL,
  `is_included`  TINYINT(1)    NOT NULL DEFAULT 1,
  `sort_order`   SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_pf_package` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE
);

CREATE TABLE `package_images` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `package_id`  INT UNSIGNED  NOT NULL,
  `url`         VARCHAR(500)  NOT NULL,
  `sort_order`  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_pi_package` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE
);

CREATE TABLE `event_types` (
  `id`    INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `name`  VARCHAR(100)  NOT NULL,
  `slug`  VARCHAR(100)  NOT NULL UNIQUE,
  `icon`  VARCHAR(100)  DEFAULT NULL,
  PRIMARY KEY (`id`)
);

CREATE TABLE `events` (
  `id`            INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `package_id`    INT UNSIGNED    DEFAULT NULL,
  `event_type_id` INT UNSIGNED    NOT NULL,
  `title`         VARCHAR(200)    NOT NULL,
  `description`   TEXT,
  `event_date`    DATE            NOT NULL,
  `start_time`    TIME            DEFAULT NULL,
  `end_time`      TIME            DEFAULT NULL,
  `guest_count`   SMALLINT UNSIGNED DEFAULT NULL,
  `status`        ENUM('upcoming','ongoing','completed','cancelled') NOT NULL DEFAULT 'upcoming',
  `is_featured`   TINYINT(1)      NOT NULL DEFAULT 0,
  `created_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_events_date`   (`event_date`),
  KEY `idx_events_status` (`status`),
  CONSTRAINT `fk_ev_package`    FOREIGN KEY (`package_id`)    REFERENCES `packages`    (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_ev_event_type` FOREIGN KEY (`event_type_id`) REFERENCES `event_types` (`id`)
);

CREATE TABLE `event_images` (
  `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `event_id`   INT UNSIGNED  NOT NULL,
  `url`        VARCHAR(500)  NOT NULL,
  `alt_text`   VARCHAR(300)  DEFAULT NULL,
  `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_ei_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
);

CREATE TABLE `gallery_categories` (
  `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100)  NOT NULL,
  `slug`       VARCHAR(100)  NOT NULL UNIQUE,
  `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
);

CREATE TABLE `gallery_items` (
  `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `category_id`   INT UNSIGNED  NOT NULL,
  `url`           VARCHAR(500)  NOT NULL,
  `thumbnail_url` VARCHAR(500)  DEFAULT NULL,
  `type`          ENUM('photo','video') NOT NULL DEFAULT 'photo',
  `caption`       VARCHAR(300)  DEFAULT NULL,
  `event_date`    DATE          DEFAULT NULL,
  `is_featured`   TINYINT(1)    NOT NULL DEFAULT 0,
  `sort_order`    SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_gi_featured` (`is_featured`),
  CONSTRAINT `fk_gi_category` FOREIGN KEY (`category_id`) REFERENCES `gallery_categories` (`id`)
);

CREATE TABLE `inquiries` (
  `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `package_id`    INT UNSIGNED  DEFAULT NULL,
  `event_type_id` INT UNSIGNED  DEFAULT NULL,
  `full_name`     VARCHAR(150)  NOT NULL,
  `email`         VARCHAR(200)  DEFAULT NULL,
  `phone`         VARCHAR(30)   NOT NULL,
  `event_date`    DATE          DEFAULT NULL,
  `guest_count`   SMALLINT UNSIGNED DEFAULT NULL,
  `message`       TEXT,
  `status`        ENUM('new','contacted','quoted','confirmed','closed') NOT NULL DEFAULT 'new',
  `source`        ENUM('website','whatsapp','phone','walk-in') NOT NULL DEFAULT 'website',
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_inq_status` (`status`),
  KEY `idx_inq_date`   (`event_date`),
  CONSTRAINT `fk_inq_package`    FOREIGN KEY (`package_id`)    REFERENCES `packages`    (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_inq_event_type` FOREIGN KEY (`event_type_id`) REFERENCES `event_types` (`id`) ON DELETE SET NULL
);

CREATE TABLE `bookings` (
  `id`               INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `inquiry_id`       INT UNSIGNED    DEFAULT NULL,
  `package_id`       INT UNSIGNED    DEFAULT NULL,
  `event_type_id`    INT UNSIGNED    NOT NULL,
  `client_name`      VARCHAR(150)    NOT NULL,
  `client_email`     VARCHAR(200)    DEFAULT NULL,
  `client_phone`     VARCHAR(30)     NOT NULL,
  `event_date`       DATE            NOT NULL,
  `start_time`       TIME            DEFAULT NULL,
  `end_time`         TIME            DEFAULT NULL,
  `guest_count`      SMALLINT UNSIGNED DEFAULT NULL,
  `total_price`      DECIMAL(12,2)   NOT NULL DEFAULT 0,
  `deposit_amount`   DECIMAL(12,2)   NOT NULL DEFAULT 0,
  `deposit_paid_at`  TIMESTAMP       DEFAULT NULL,
  `status`           ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  `notes`            TEXT,
  `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_bookings_date` (`event_date`),
  KEY `idx_bk_status` (`status`),
  CONSTRAINT `fk_bk_inquiry`    FOREIGN KEY (`inquiry_id`)    REFERENCES `inquiries`   (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_bk_package`    FOREIGN KEY (`package_id`)    REFERENCES `packages`    (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_bk_event_type` FOREIGN KEY (`event_type_id`) REFERENCES `event_types` (`id`)
);

CREATE TABLE `booking_payments` (
  `id`               INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `booking_id`       INT UNSIGNED    NOT NULL,
  `amount`           DECIMAL(12,2)   NOT NULL,
  `payment_method`   ENUM('cash','card','bank_transfer','instapay') NOT NULL DEFAULT 'cash',
  `payment_date`     DATE            NOT NULL,
  `reference_number` VARCHAR(100)    DEFAULT NULL,
  `notes`            TEXT,
  `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_bp_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
);

CREATE TABLE `reviews` (
  `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `booking_id`    INT UNSIGNED  DEFAULT NULL,
  `event_type_id` INT UNSIGNED  DEFAULT NULL,
  `client_name`   VARCHAR(150)  NOT NULL,
  `couple_names`  VARCHAR(200)  DEFAULT NULL,
  `event_date`    DATE          DEFAULT NULL,
  `rating`        TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `review_text`   TEXT          NOT NULL,
  `photo_url`     VARCHAR(500)  DEFAULT NULL,
  `is_featured`   TINYINT(1)    NOT NULL DEFAULT 0,
  `is_approved`   TINYINT(1)    NOT NULL DEFAULT 0,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_rv_featured`  (`is_featured`),
  KEY `idx_rv_approved`  (`is_approved`),
  CONSTRAINT `fk_rv_booking`    FOREIGN KEY (`booking_id`)    REFERENCES `bookings`    (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_rv_event_type` FOREIGN KEY (`event_type_id`) REFERENCES `event_types` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_rv_rating`    CHECK (`rating` BETWEEN 1 AND 5)
);

CREATE TABLE `team_members` (
  `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(150)  NOT NULL,
  `role`       VARCHAR(150)  NOT NULL,
  `bio`        TEXT,
  `photo_url`  VARCHAR(500)  DEFAULT NULL,
  `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `is_active`  TINYINT(1)    NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);

CREATE TABLE `faqs` (
  `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `question`   VARCHAR(500)  NOT NULL,
  `answer`     TEXT          NOT NULL,
  `category`   VARCHAR(100)  DEFAULT NULL,
  `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `is_active`  TINYINT(1)    NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_faq_category` (`category`)
);

CREATE TABLE `blog_posts` (
  `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `title`        VARCHAR(300)  NOT NULL,
  `slug`         VARCHAR(300)  NOT NULL UNIQUE,
  `excerpt`      VARCHAR(500)  DEFAULT NULL,
  `body`         LONGTEXT      NOT NULL,
  `cover_image`  VARCHAR(500)  DEFAULT NULL,
  `author_id`    INT UNSIGNED  DEFAULT NULL,
  `status`       ENUM('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` TIMESTAMP     DEFAULT NULL,
  `created_at`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_bp_status`       (`status`),
  KEY `idx_bp_published_at` (`published_at`),
  CONSTRAINT `fk_bp_author` FOREIGN KEY (`author_id`) REFERENCES `team_members` (`id`) ON DELETE SET NULL
);

CREATE TABLE `amenities` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(150)  NOT NULL,
  `icon`        VARCHAR(100)  DEFAULT NULL,
  `description` VARCHAR(300)  DEFAULT NULL,
  `is_active`   TINYINT(1)    NOT NULL DEFAULT 1,
  `sort_order`  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
);

CREATE TABLE `site_settings` (
  `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `key`        VARCHAR(100)  NOT NULL UNIQUE,
  `value`      TEXT,
  `updated_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);
