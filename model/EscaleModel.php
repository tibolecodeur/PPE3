<?php

require_once __DIR__ . "/Connexion.php";

// Liste
function getEscales() {
    $pdo = getConnexion();
    $sql = "
        SELECT 
            e.id_escale,
            e.date_arrive,
            e.date_depart,

            f.type AS fret_type,
            f.libelle AS fret_libelle,

            d.nom AS docker_nom,
            d.prenom AS docker_prenom,

            p1.nom AS pilote1_nom,
            p1.prenom AS pilote1_prenom,

            p2.nom AS pilote2_nom,
            p2.prenom AS pilote2_prenom,

            pa.id_poste_accostage,
            q.nom AS quai_nom,

            n.nom AS navire_nom
        FROM escale e
        JOIN fret f ON f.id_fret = e.id_fret
        JOIN employee d ON d.id_employee = e.id_employee
        JOIN employee p1 ON p1.id_employee = e.id_employee_1
        JOIN employee p2 ON p2.id_employee = e.id_employee_2
        JOIN poste_accostage pa ON pa.id_poste_accostage = e.id_poste_accostage
        JOIN quai q ON q.id_quai = pa.id_quai
        JOIN navire n ON n.id_navire = e.id_navire
        ORDER BY e.id_escale ASC
    ";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}


// Une escale
function getEscaleById($id_escale) {
    $pdo = getConnexion();

    $stmt = $pdo->prepare("
        SELECT 
            e.*,

            -- FRET
            f.type AS fret_type,
            f.libelle AS fret_libelle,

            -- DOCKER
            d.nom AS docker_nom,
            d.prenom AS docker_prenom,

            -- PILOTE 1
            p1.nom AS pilote1_nom,
            p1.prenom AS pilote1_prenom,

            -- PILOTE 2
            p2.nom AS pilote2_nom,
            p2.prenom AS pilote2_prenom,

            -- NAVIRE
            n.nom AS navire_nom,

            -- POSTE + QUAI
            pa.id_poste_accostage,
            q.nom AS quai_nom

        FROM escale e
        
        JOIN fret f ON f.id_fret = e.id_fret
        JOIN employee d ON d.id_employee = e.id_employee
        
        JOIN employee p1 ON p1.id_employee = e.id_employee_1
        JOIN employee p2 ON p2.id_employee = e.id_employee_2
        
        JOIN navire n ON n.id_navire = e.id_navire

        JOIN poste_accostage pa ON pa.id_poste_accostage = e.id_poste_accostage
        JOIN quai q ON q.id_quai = pa.id_quai

        WHERE e.id_escale = ?
    ");

    $stmt->execute([$id_escale]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


// Création
function insertEscale($date_arrive, $date_depart, $id_fret, $id_docker, $id_pilote1, $id_pilote2, $id_poste_accostage, $id_navire) {
    $pdo = getConnexion();
    $stmt = $pdo->prepare("
        INSERT INTO escale (date_arrive, date_depart, id_fret, id_employee, id_employee_1, id_employee_2, id_poste_accostage, id_navire)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$date_arrive, $date_depart, $id_fret, $id_docker, $id_pilote1, $id_pilote2, $id_poste_accostage, $id_navire]);
}

// Modification
function updateEscale($id_escale, $date_arrive, $date_depart, $id_fret, $id_docker, $id_pilote1, $id_pilote2, $id_poste_accostage, $id_navire) {
    $pdo = getConnexion();
    $stmt = $pdo->prepare("
        UPDATE escale SET 
            date_arrive = ?, 
            date_depart = ?, 
            id_fret = ?, 
            id_employee = ?, 
            id_employee_1 = ?, 
            id_employee_2 = ?, 
            id_poste_accostage = ?, 
            id_navire = ?
        WHERE id_escale = ?
    ");

    $stmt->execute([
        $date_arrive,
        $date_depart,
        $id_fret,
        $id_docker,
        $id_pilote1,
        $id_pilote2,
        $id_poste_accostage,
        $id_navire,
        $id_escale
    ]);
}


// Données des listes déroulantes du formulaire d'escale
function getListesEscale() {
    $pdo = getConnexion();
    return [
        'frets'   => $pdo->query("SELECT id_fret, type, libelle FROM fret ORDER BY type")->fetchAll(PDO::FETCH_ASSOC),
        'dockers' => $pdo->query("SELECT e.id_employee, e.nom, e.prenom FROM employee e JOIN docker d ON d.id_employee = e.id_employee ORDER BY e.nom")->fetchAll(PDO::FETCH_ASSOC),
        'pilotes' => $pdo->query("SELECT e.id_employee, e.nom, e.prenom FROM employee e JOIN pilote p ON p.id_employee = e.id_employee ORDER BY e.nom")->fetchAll(PDO::FETCH_ASSOC),
        'postes'  => $pdo->query("SELECT pa.id_poste_accostage, q.id_quai, q.nom AS quai_nom, q.tirant_eau_max FROM poste_accostage pa JOIN quai q ON q.id_quai = pa.id_quai ORDER BY q.nom, pa.id_poste_accostage")->fetchAll(PDO::FETCH_ASSOC),
        'navires' => $pdo->query("SELECT id_navire, nom, tirant_eau FROM navire ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC),
    ];
}

// Vérifie les règles métier d'une escale. Renvoie un tableau [champ => message], vide si tout est valide.
function validerEscale(array $d, array $listes, int $id_escale = 0) {
    $erreurs = [];
    $existe = fn($liste, $cle, $id) => in_array((int)$id, array_map('intval', array_column($listes[$liste], $cle)), true);

    $dateValide = fn($v) => ($dt = DateTime::createFromFormat('!Y-m-d', (string)$v)) && $dt->format('Y-m-d') === $v;
    if (!$dateValide($d['date_arrive'])) $erreurs['date_arrive'] = "Date d'arrivée invalide.";
    if (!$dateValide($d['date_depart'])) $erreurs['date_depart'] = "Date de départ invalide.";
    if (!$erreurs && $d['date_depart'] < $d['date_arrive']) {
        $erreurs['date_depart'] = "La date de départ doit être postérieure ou égale à la date d'arrivée.";
    }

    if (!$existe('frets', 'id_fret', $d['id_fret'])) $erreurs['id_fret'] = "Choisissez un fret.";
    if (!$existe('dockers', 'id_employee', $d['id_docker'])) $erreurs['id_docker'] = "Choisissez un docker.";
    if (!$existe('pilotes', 'id_employee', $d['id_pilote1'])) $erreurs['id_pilote1'] = "Choisissez le pilote 1.";
    if (!$existe('pilotes', 'id_employee', $d['id_pilote2'])) $erreurs['id_pilote2'] = "Choisissez le pilote 2.";
    if (!$existe('postes', 'id_poste_accostage', $d['id_poste_accostage'])) $erreurs['id_poste_accostage'] = "Choisissez un poste d'accostage.";
    if (!$existe('navires', 'id_navire', $d['id_navire'])) $erreurs['id_navire'] = "Choisissez un navire.";

    if (!isset($erreurs['id_pilote1']) && !isset($erreurs['id_pilote2']) &&(int)$d['id_pilote1'] === (int)$d['id_pilote2']) {
        $erreurs['id_pilote2'] = "Les deux pilotes doivent être différents.";
    }

    if ($erreurs) return $erreurs;

    $pdo = getConnexion();
    $poste = array_column($listes['postes'], null, 'id_poste_accostage')[(int)$d['id_poste_accostage']];
    $navire = array_column($listes['navires'], null, 'id_navire')[(int)$d['id_navire']];

    // Poste déjà réservé sur une période qui chevauche (départ inconnu = occupé sans fin)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM escale
        WHERE id_poste_accostage = ? AND id_escale <> ?
          AND date_arrive <= ? AND (date_depart IS NULL OR date_depart >= ?)
    ");
    $stmt->execute([$d['id_poste_accostage'], $id_escale, $d['date_depart'], $d['date_arrive']]);
    if ($stmt->fetchColumn() > 0) {
        $erreurs['id_poste_accostage'] = "Ce poste est déjà réservé sur cette période.";
    }

    // Tirant d'eau du navire compatible avec le quai
    if ($navire['tirant_eau'] !== null && $poste['tirant_eau_max'] !== null && (float)$navire['tirant_eau'] > (float)$poste['tirant_eau_max']) {
        $erreurs['id_navire'] = "Tirant d'eau du navire ({$navire['tirant_eau']} m) supérieur au maximum du quai {$poste['quai_nom']} ({$poste['tirant_eau_max']} m).";
    }

    // Fret accepté par le quai (un quai sans fret déclaré n'a pas de restriction)
    $stmt = $pdo->prepare("SELECT id_fret FROM fret_quai WHERE id_quai = ?");
    $stmt->execute([$poste['id_quai']]);
    $fretsAutorises = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    if ($fretsAutorises && !in_array((int)$d['id_fret'], $fretsAutorises, true)) {
        $erreurs['id_fret'] = "Ce type de fret n'est pas accepté par le quai {$poste['quai_nom']}.";
    }

    return $erreurs;
}

// Suppression
function deleteEscale($id_escale) {
    $pdo = getConnexion();
    $stmt = $pdo->prepare("DELETE FROM escale WHERE id_escale=?");
    $stmt->execute([$id_escale]);
}
?>
