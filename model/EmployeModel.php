<?php

// Inclure le fichier de connexion partagé
require_once __DIR__ . "/Connexion.php";

function getEmployes() {
    $pdo = getConnexion();
    return $pdo->query("SELECT * FROM employee ORDER BY id_employee")->fetchAll(PDO::FETCH_ASSOC);
}

function getEmployeById($id) {
    $pdo = getConnexion();
    $stmt = $pdo->prepare("SELECT * FROM employee WHERE id_employee = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Rôles possibles : chaque rôle correspond à une table (pilote, docker) référencée par les escales.
const ROLES_EMPLOYE = ['pilote', 'docker'];

// Nombre d'escales où l'employé intervient (docker, pilote 1 ou pilote 2).
function countEscalesByEmploye($id) {
    $stmt = getConnexion()->prepare("SELECT COUNT(*) FROM escale WHERE id_employee = ? OR id_employee_1 = ? OR id_employee_2 = ?");
    $stmt->execute([$id, $id, $id]);
    return (int)$stmt->fetchColumn();
}

function insertEmploye($nom, $prenom, $telephone, $role) {
    $pdo = getConnexion();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO employee (nom, prenom, num_tel, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $telephone, $role]);
        $id = (int)$pdo->lastInsertId();
        // $role est validé contre ROLES_EMPLOYE par le contrôleur : nom de table sûr
        $pdo->prepare("INSERT INTO $role (id_employee) VALUES (?)")->execute([$id]);
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

// Renvoie false si le changement de rôle est impossible (employé déjà affecté à des escales).
function updateEmploye($id, $nom, $prenom, $telephone, $role) {
    $ancien = getEmployeById($id);
    $changeRole = $ancien && $ancien['role'] !== $role;
    if ($changeRole && countEscalesByEmploye($id) > 0) {
        return false;
    }

    $pdo = getConnexion();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("UPDATE employee SET nom=?, prenom=?, num_tel=?, role=? WHERE id_employee=?");
        $stmt->execute([$nom, $prenom, $telephone, $role, $id]);
        if ($changeRole) {
            // Rôle modifié (aucune escale) : déplacer l'employé vers la table de son nouveau rôle
            $pdo->prepare("DELETE FROM pilote WHERE id_employee = ?")->execute([$id]);
            $pdo->prepare("DELETE FROM docker WHERE id_employee = ?")->execute([$id]);
        }
        // S'assurer que l'employé figure dans la table de son rôle
        $pdo->prepare("INSERT IGNORE INTO $role (id_employee) VALUES (?)")->execute([$id]);
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
    return true;
}

// Renvoie false si l'employé est affecté à au moins une escale.
function deleteEmploye($id) {
    if (countEscalesByEmploye($id) > 0) {
        return false;
    }

    $pdo = getConnexion();
    $pdo->beginTransaction();
    try {
        $pdo->prepare("DELETE FROM pilote WHERE id_employee = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM docker WHERE id_employee = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM employee WHERE id_employee = ?")->execute([$id]);
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
    return true;
}

?>
