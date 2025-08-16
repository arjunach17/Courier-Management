ALTER TABLE `courier`
ADD COLUMN `role` ENUM('sent', 'receiving', 'received') DEFAULT 'sent';
