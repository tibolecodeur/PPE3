-- Migration à appliquer UNE FOIS sur une base `escale` importée AVANT les corrections critiques.
-- (Une base créée à partir du nouveau database/escale.sql n'en a pas besoin.)
-- Import : phpMyAdmin > base escale > Importer, ou : mysql -u root escale < database/migration_critique.sql

SET FOREIGN_KEY_CHECKS = 0;

-- C2 : identifiants générés par la base
ALTER TABLE `armateur`        MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `navire`          MODIFY `id_navire` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `quai`            MODIFY `id_quai` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `poste_accostage` MODIFY `id_poste_accostage` int(11) NOT NULL AUTO_INCREMENT;

SET FOREIGN_KEY_CHECKS = 1;

-- C9 : la colonne `role` suit les tables pilote / docker (référencées par les escales)
UPDATE `employee` e JOIN `pilote` p ON p.id_employee = e.id_employee SET e.role = 'pilote';
UPDATE `employee` e JOIN `docker` d ON d.id_employee = e.id_employee SET e.role = 'docker';
-- Employés qui ne figurent dans aucune des deux tables : ajout selon leur rôle
INSERT IGNORE INTO `pilote` (id_employee) SELECT id_employee FROM `employee` WHERE role = 'pilote' AND id_employee NOT IN (SELECT id_employee FROM `docker`);
INSERT IGNORE INTO `docker` (id_employee) SELECT id_employee FROM `employee` WHERE role = 'docker' AND id_employee NOT IN (SELECT id_employee FROM `pilote`);

-- C8 : compte admin initial s'il n'existe aucun utilisateur
-- (login « admin », mot de passe « Rochelle-Admin-2026 », à changer immédiatement)
INSERT INTO `utilisateur` (`nom`, `login`, `mdp`, `id_role`)
SELECT 'Administrateur', 'admin', '$2y$10$wkTVpT3Du1QUw7d5E9e3yOfN47SNIkqq0Jc1fZ6Z0/5OowVfQHoQS', 1
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `utilisateur`);
-- Les anciens mots de passe SHA-256 sont convertis automatiquement à la prochaine connexion.
