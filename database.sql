-- ============================================================
-- PARFUMANTO Perfume E-Commerce Database
-- Database Name: group12_Perfumestore
-- University ICT Group 12 Project
-- ============================================================

CREATE DATABASE IF NOT EXISTS `group12_Perfumestore`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `group12_Perfumestore`;

-- Disable foreign key checks temporarily so tables can be recreated cleanly
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `newsletter`;
DROP TABLE IF EXISTS `messages`;
DROP TABLE IF EXISTS `posts`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `wishlist`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `order_tracking`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- 1. USERS TABLE
-- Stores both customers and admin accounts.
-- Passwords are stored securely using PHP password_hash().
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `user_id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) DEFAULT '',
  `address` TEXT,
  `role` ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. CATEGORIES TABLE
-- Perfume collection categories (Women, Men, Unisex).
-- ------------------------------------------------------------
CREATE TABLE `categories` (
  `category_id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `uq_categories_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. PRODUCTS TABLE
-- Stores perfume details, fragrance notes, stock, and image path.
-- ------------------------------------------------------------
CREATE TABLE `products` (
  `product_id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `brand` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `fragrance_type` VARCHAR(80) NOT NULL,
  `notes` TEXT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `stock` INT NOT NULL DEFAULT 0,
  `image` VARCHAR(255) NOT NULL,
  `category_id` INT NOT NULL,
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`product_id`),
  KEY `idx_products_category` (`category_id`),
  CONSTRAINT `fk_products_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. ORDERS TABLE
-- Customer orders with shipping address, payment method, and status.
-- ------------------------------------------------------------
CREATE TABLE `orders` (
  `order_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `order_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `address` TEXT NOT NULL,
  `payment_method` VARCHAR(50) NOT NULL,
  `payment_status` VARCHAR(50) NOT NULL DEFAULT 'Pending',
  `status` VARCHAR(50) NOT NULL DEFAULT 'Order placed',
  PRIMARY KEY (`order_id`),
  KEY `idx_orders_user` (`user_id`),
  CONSTRAINT `fk_orders_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. ORDER ITEMS TABLE
-- Line items belonging to each order.
-- ------------------------------------------------------------
CREATE TABLE `order_items` (
  `item_id` INT NOT NULL AUTO_INCREMENT,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`item_id`),
  KEY `idx_order_items_order` (`order_id`),
  KEY `idx_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_order_items_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. ORDER TRACKING TABLE
-- History of status updates for the order tracking timeline.
-- ------------------------------------------------------------
CREATE TABLE `order_tracking` (
  `tracking_id` INT NOT NULL AUTO_INCREMENT,
  `order_id` INT NOT NULL,
  `status` VARCHAR(50) NOT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`tracking_id`),
  KEY `idx_order_tracking_order` (`order_id`),
  CONSTRAINT `fk_order_tracking_order`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 7. PAYMENTS TABLE
-- Stores payment method, status, bank receipt image path, and reference.
-- NEVER stores card numbers or CVVs.
-- ------------------------------------------------------------
CREATE TABLE `payments` (
  `payment_id` INT NOT NULL AUTO_INCREMENT,
  `order_id` INT NOT NULL,
  `method` VARCHAR(50) NOT NULL,
  `receipt_image` VARCHAR(255) DEFAULT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'Pending',
  `reference` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`payment_id`),
  KEY `idx_payments_order` (`order_id`),
  CONSTRAINT `fk_payments_order`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 8. WISHLIST TABLE
-- Saved favourite perfumes per user.
-- ------------------------------------------------------------
CREATE TABLE `wishlist` (
  `wishlist_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `added_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`wishlist_id`),
  UNIQUE KEY `uq_wishlist_user_product` (`user_id`, `product_id`),
  KEY `idx_wishlist_product` (`product_id`),
  CONSTRAINT `fk_wishlist_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_wishlist_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 9. REVIEWS TABLE
-- Customer ratings (1-5) and comments per product.
-- ------------------------------------------------------------
CREATE TABLE `reviews` (
  `review_id` INT NOT NULL AUTO_INCREMENT,
  `product_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `rating` INT NOT NULL,
  `comment` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`review_id`),
  KEY `idx_reviews_product` (`product_id`),
  KEY `idx_reviews_user` (`user_id`),
  CONSTRAINT `fk_reviews_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 10. POSTS TABLE (Journal / Editorial Blog)
-- Stores fragrance stories, guides, and editorial posts.
-- ------------------------------------------------------------
CREATE TABLE `posts` (
  `post_id` INT NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `post_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`post_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 11. MESSAGES TABLE (Contact Us Submissions)
-- Stores inquiries submitted via the Contact page.
-- ------------------------------------------------------------
CREATE TABLE `messages` (
  `message_id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) DEFAULT '',
  `subject` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `sent_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`message_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 12. NEWSLETTER TABLE
-- Stores email addresses subscribed to the newsletter.
-- ------------------------------------------------------------
CREATE TABLE `newsletter` (
  `subscriber_id` INT NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(150) NOT NULL,
  `subscribed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`subscriber_id`),
  UNIQUE KEY `uq_newsletter_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SAMPLE DATA INSERTS
-- ============================================================

-- Users:
-- Admin:    admin@parfumanto.com    / Admin@123
-- Customer: claire@parfumanto.com   / Customer@123
-- Customer: julian@parfumanto.com   / Customer@123
INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `phone`, `address`, `role`, `created_at`) VALUES
(1, 'Elena Vance', 'admin@parfumanto.com', '$2y$10$Uu5nnujVKxc9tO0xbDy1G.bPG4KMgj6k8Jmy4WX4o2fH/NFI/biPG', '+1 (212) 555-0100', '418 Rue Saint-Honoré Suite 4, New York, NY 10012', 'admin', '2026-01-10 09:00:00'),
(2, 'Claire Moreau', 'claire@parfumanto.com', '$2y$10$BRNWRoqNrNOkgrVsHygQLu5zu14pN6G2aGU18aIJrZBpSzOB3IZYm', '+1 (212) 555-0148', '742 Mercer Street, Apt 5B, New York, NY 10013', 'customer', '2026-02-02 14:30:00'),
(3, 'Julian Sterling', 'julian@parfumanto.com', '$2y$10$P/WPUr4sdiMHtJb0/t53/.B3zyMKAaxWrIvXybRxOBCyTOPt2lNL6', '+1 (310) 555-0192', '920 Melrose Place, Los Angeles, CA 90069', 'customer', '2026-02-15 11:15:00');

-- Categories
INSERT INTO `categories` (`category_id`, `name`) VALUES
(1, 'Women'),
(2, 'Men'),
(3, 'Unisex');

-- Products (12 Luxury Perfumes; first 4 are Featured Best Sellers)
INSERT INTO `products` (`product_id`, `name`, `brand`, `description`, `fragrance_type`, `notes`, `price`, `stock`, `image`, `category_id`, `featured`, `created_at`) VALUES
(1, 'Coco Mademoiselle', 'Chanel',
 'An irresistible, luminous ambery-floral composition crafted for an independent spirit. Sparkling Calabrian orange opens into a sensual heart of Turkish rose and jasmine before settling into refined patchouli and white musk.',
 'Floral', 'Top: Orange, Bergamot, Grapefruit | Heart: Rose, Jasmine, Litchi | Base: Patchouli, Vetiver, Vanilla, White Musk',
 158.00, 24, 'assets/images/product-coco-mademoiselle.jpg', 1, 1, '2026-01-15 10:00:00'),

(2, 'Vanilla Sex', 'Tom Ford',
 'An unforgettable interplay of warm, radiant vanilla tincture and velvety almond. Crafted to feel both intimate and opulent, this amber gourmand settles into creamy sandalwood and tonka bean.',
 'Amber Gourmand', 'Top: Bitter Almond | Heart: Vanilla Tincture India, Floral Accord | Base: Vanilla Absolute, Tonka Bean, Sandalwood',
 178.00, 18, 'assets/images/product-vanilla-sex.jpg', 3, 1, '2026-01-16 10:00:00'),

(3, 'Blanche', 'Byredo',
 'A study in purity, crisp linen, and bare skin. Blanche balances luminous aldehydes and delicate white rose with soft peony, violet, and a lingering whisper of sandalwood and musk.',
 'Fresh Floral', 'Top: Aldehydes, Pink Pepper, White Rose | Heart: Neroli, Peony, Violet | Base: Blonde Woods, Musk, Sandalwood',
 165.00, 20, 'assets/images/product-blanche.jpg', 1, 1, '2026-01-17 10:00:00'),

(4, 'Honour', 'Amouage',
 'Inspired by Madame Butterfly, Honour is an opulent white-floral extrait celebrating grace and devotion. Tuberose, gardenia, and jasmine bloom over warm frankincense and resinous amber.',
 'White Floral', 'Top: Pepper, Rhubarb, Coriander | Heart: Jasmine, Tuberose, Gardenia, Lily of the Valley | Base: Vetiver, Opoponax, Amber, Frankincense',
 210.00, 14, 'assets/images/product-honour.jpg', 1, 1, '2026-01-18 10:00:00'),

(5, 'Baccarat Rouge 540', 'Maison Francis Kurkdjian',
 'Luminous and poetic, this iconic woody ambery fragrance rests on the skin like an amber, floral, and cedarwood breeze. Crafted with rare saffron and mineral ambergris.',
 'Amber Floral', 'Top: Saffron, Jasmine | Heart: Amberwood, Ambergris | Base: Fir Resin, Cedar',
 325.00, 12, 'assets/images/product-baccarat.svg', 3, 0, '2026-01-20 10:00:00'),

(6, 'Oud Wood', 'Tom Ford',
 'Rare, exotic, and enveloping. Smoky oud wood meets warm cardamom, rosewood, and creamy sandalwood for a timeless evening signature of quiet authority.',
 'Woody Spicy', 'Top: Rosewood, Cardamom, Chinese Pepper | Heart: Oud Wood, Sandalwood, Vetiver | Base: Tonka Bean, Amber, Vanilla',
 285.00, 16, 'assets/images/product-oud-wood.svg', 2, 0, '2026-01-22 10:00:00'),

(7, 'Aventus', 'Creed',
 'A bold, charismatic chypre celebrating strength and vision. Hand-picked blackcurrant and Calabrian bergamot merge with smoky birch, patchouli, and rich oakmoss.',
 'Woody Chypre', 'Top: Bergamot, Blackcurrant, Apple, Pineapple | Heart: Birch, Patchouli, Moroccan Jasmine, Rose | Base: Musk, Oakmoss, Ambergris, Vanilla',
 365.00, 10, 'assets/images/product-aventus.svg', 2, 0, '2026-01-24 10:00:00'),

(8, 'Philosykos', 'Diptyque',
 'A sun-drenched memory of a Greek fig grove in high summer. Fresh green fig leaf, milky sap, and warm sun-baked cedar capture every part of the tree.',
 'Woody Green', 'Top: Fig Leaf, Fig | Heart: Green Notes, Coconut | Base: Fig Tree, Woody Notes, Cedar',
 175.00, 22, 'assets/images/product-philosykos.svg', 3, 0, '2026-01-26 10:00:00'),

(9, 'Bleu de Chanel', 'Chanel',
 'An aromatic-woody composition of enduring sophistication. Crisp citrus and pink pepper give way to noble New Caledonian sandalwood and dry cedar.',
 'Woody Aromatic', 'Top: Grapefruit, Lemon, Mint, Pink Pepper | Heart: Ginger, Nutmeg, Jasmine | Base: Incense, Vetiver, Cedar, Sandalwood',
 148.00, 28, 'assets/images/product-bleu-chanel.svg', 2, 0, '2026-01-28 10:00:00'),

(10, 'Gypsy Water', 'Byredo',
 'An ode to wanderlust and open forest air. Zesty bergamot and crushed juniper berries melt into warm pine needles, smoky incense, and golden vanilla.',
 'Woody Aromatic', 'Top: Bergamot, Lemon, Pepper, Juniper Berries | Heart: Incense, Pine Needles, Orris Root | Base: Amber, Vanilla, Sandalwood',
 195.00, 19, 'assets/images/product-gypsy-water.svg', 3, 0, '2026-02-01 10:00:00'),

(11, 'Wood Sage & Sea Salt', 'Jo Malone',
 'Windswept coastal cliffs and mineral sea spray softened by earthy wild sage and ambrette seed. Effortlessly fresh, serene, and modern.',
 'Fresh Aromatic', 'Top: Ambrette Seeds | Heart: Sea Salt | Base: Sage, Red Algae, Grapefruit',
 155.00, 30, 'assets/images/product-wood-sage.svg', 3, 0, '2026-02-03 10:00:00'),

(12, 'Interlude Man', 'Amouage',
 'A dramatic spicy-ambery creation built around smoky frankincense, oregano, and rich myrrh, balanced by warm leather and smoked agarwood.',
 'Amber Spicy', 'Top: Bergamot, Oregano, Pimento Berry | Heart: Amber, Frankincense, Opoponax, Labdanum | Base: Leather, Agarwood Smoke, Patchouli, Sandalwood',
 245.00, 11, 'assets/images/product-interlude.svg', 2, 0, '2026-02-05 10:00:00');

-- Reviews (provides realistic ratings and review counts for products)
INSERT INTO `reviews` (`product_id`, `user_id`, `rating`, `comment`, `created_at`) VALUES
(1, 2, 5, 'Timeless elegance in a bottle. The dry-down of rose and patchouli lasts effortlessly from morning into evening.', '2026-02-10 12:00:00'),
(1, 3, 5, 'Gifted this to my sister and she adores how bright yet sophisticated it feels.', '2026-02-14 15:20:00'),
(2, 2, 5, 'Warm, velvety vanilla without ever feeling overly sweet. The bitter almond opening is intoxicating.', '2026-02-18 18:45:00'),
(2, 3, 5, 'Rich sillage and unmistakable Tom Ford depth. Easily my favourite cold-weather scent.', '2026-02-20 09:10:00'),
(3, 2, 5, 'Smells like crisp hotel linen and morning light. Clean, subtle, and endlessly wearable.', '2026-02-21 14:00:00'),
(3, 3, 4, 'Delicate and airy; a wonderful everyday fragrance when you want quiet luxury.', '2026-02-22 16:30:00'),
(4, 2, 5, 'Pure artistry from Amouage. The white florals and frankincense create an unforgettable aura.', '2026-02-24 11:05:00'),
(5, 3, 5, 'Instant signature scent. Effortlessly fills a room without ever feeling heavy.', '2026-02-26 20:00:00'),
(6, 3, 5, 'Smooth, refined oud and sandalwood. Tailored and understated.', '2026-02-27 13:15:00'),
(8, 2, 5, 'Captures the entire fig tree—green leaf, fruit, and sun-warmed bark.', '2026-03-01 10:40:00');

-- Editorial Journal Posts (6 Posts)
INSERT INTO `posts` (`post_id`, `title`, `description`, `image`, `post_date`) VALUES
(1, 'The Art of Layering Scents for Quiet Luxury',
 'Layering fragrances allows you to compose an olfactory signature that is unmistakably yours. Start with a clean, linear skin scent such as Blanche or Wood Sage & Sea Salt as your canvas, then mist a deeper amber or oud composition onto pulse points. Allow fifteen minutes between layers so the top notes settle without competing, letting the heart notes weave together naturally on warm skin.',
 'assets/images/journal-1.svg', '2026-02-01 09:00:00'),

(2, 'Understanding Fragrance Concentrations: Extrait vs. Eau de Parfum',
 'Every bottle tells its story through concentration. While Eau de Toilette carries 5–15% aromatic oils for airy daytime wear, Eau de Parfum deepens to 15–20% for nuanced eight-hour longevity. Extrait de Parfum—the pinnacle of haute parfumerie—reaches 20–30%, revealing its resinous base notes slowly and intimately across the skin.',
 'assets/images/journal-2.svg', '2026-02-08 09:00:00'),

(3, 'Inside the White Floral: Jasmine, Tuberose & Gardenia',
 'White florals have captivated perfumers from Grasse to Muscat for centuries. Harvested at dawn before the sun draws away their volatile oils, jasmine sambac and night-blooming tuberose lend luminous warmth to compositions like Amouage Honour. Paired with crisp bergamot or smoky frankincense, white petals achieve rare architectural poise.',
 'assets/images/journal-3.svg', '2026-02-15 09:00:00'),

(4, 'How Season and Temperature Shape Your Perfume',
 'Fragrance is a living chemistry between botanicals and warmth. In crisp autumn and winter air, dense spices, vanilla tincture, and aged sandalwood bloom slowly without overwhelming the senses. When summer arrives, sparkling neroli, fig leaf, and mineral sea salt thrive in the heat, keeping your trail effortless and luminous.',
 'assets/images/journal-4.svg', '2026-02-22 09:00:00'),

(5, 'Preserving Your Collection: Light, Heat & Glass',
 'Fine perfume deserves the same care as vintage wine. Direct sunlight and bathroom humidity accelerate oxidation, muting delicate citrus and floral top notes within months. Store your flacons upright inside a cool, shaded cabinet or dressing drawer—away from radiators and windows—to preserve every facet of the perfumer’s formula.',
 'assets/images/journal-5.svg', '2026-03-01 09:00:00'),

(6, 'From Grasse to Muscat: Houses Defining Modern Perfumery',
 'Today’s most compelling houses bridge heritage craftsmanship with contemporary minimalism. While historic French ateliers refine timeless chypre structures, independent Scandinavian and Omani perfumers explore raw mineral woods, crisp aldehydes, and rare resins—offering collectors a richer palette than ever before.',
 'assets/images/journal-6.svg', '2026-03-08 09:00:00');

-- Sample Order + Tracking + Payment (so Order History & Tracking work immediately)
INSERT INTO `orders` (`order_id`, `user_id`, `order_date`, `total_amount`, `address`, `payment_method`, `payment_status`, `status`) VALUES
(1, 2, '2026-03-05 15:20:00', 336.00, '742 Mercer Street, Apt 5B, New York, NY 10013', 'Card (Simulated)', 'Paid', 'Shipped');

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 158.00),
(1, 2, 1, 178.00);

INSERT INTO `order_tracking` (`order_id`, `status`, `updated_at`) VALUES
(1, 'Order placed', '2026-03-05 15:20:00'),
(1, 'Processing', '2026-03-06 09:30:00'),
(1, 'Shipped', '2026-03-07 14:15:00');

INSERT INTO `payments` (`order_id`, `method`, `receipt_image`, `status`, `reference`) VALUES
(1, 'Card (Simulated)', NULL, 'Paid', 'PARF-SIM-849201');

-- Sample Wishlist
INSERT INTO `wishlist` (`user_id`, `product_id`, `added_at`) VALUES
(2, 3, '2026-03-06 10:00:00'),
(2, 5, '2026-03-06 10:05:00');

-- Sample Newsletter Subscribers
INSERT INTO `newsletter` (`email`, `subscribed_at`) VALUES
('claire@parfumanto.com', '2026-02-05 09:00:00'),
('atelier@parfumanto.com', '2026-02-12 11:30:00');

-- Sample Contact Message
INSERT INTO `messages` (`name`, `email`, `phone`, `subject`, `message`, `sent_at`) VALUES
('Claire Moreau', 'claire@parfumanto.com', '+1 (212) 555-0148', 'Private Fragrance Consultation', 'Hello Parfumanto team, do you offer private scent consultations at your boutique this Friday afternoon?', '2026-03-08 16:45:00');
