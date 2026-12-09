USE `cinema7a`;

CREATE TABLE IF NOT EXISTS `foods` (
    `id` varchar(36) NOT NULL,
    `gambar` varchar(255) DEFAULT NULL,
    `nama` varchar(255) NOT NULL,
    `kategori` enum('popcorn','bakery','drink') NOT NULL,
    `harga` decimal(10,2) NOT NULL,
    `stok` int unsigned NOT NULL DEFAULT 0,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `foods` (`id`, `nama`, `kategori`, `harga`, `stok`, `created_at`, `updated_at`) VALUES
('1', 'Popcorn Original', 'popcorn', 18000.00, 20, NOW(), NOW()),
('2', 'Croissant', 'bakery', 15000.00, 15, NOW(), NOW()),
('3', 'Es Teh', 'drink', 5000.00, 30, NOW(), NOW());
