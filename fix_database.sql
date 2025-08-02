-- Correction de la structure de la table client
ALTER TABLE `client` MODIFY `telephone` varchar(20) NOT NULL;

-- Correction de la structure de la table reservation
ALTER TABLE `reservation` MODIFY `phone` varchar(20) NOT NULL;

-- Mise à jour des données existantes pour assurer la cohérence
UPDATE `client` SET `telephone` = CAST(`telephone` AS CHAR) WHERE 1;
UPDATE `reservation` SET `phone` = CAST(`phone` AS CHAR) WHERE 1; 