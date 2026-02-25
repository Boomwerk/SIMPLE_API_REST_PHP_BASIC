<?php

function getFormations() {
    $pdo = getConnexion();

    $req = "SELECT f.id, f.titre as titre_formation, f.description, f.image, c.titre as titre_categorie FROM formation f INNER JOIN categorie c ON f.categorie_id = c.id";
    $req = $pdo->prepare($req);
    $req->execute();
    $formations = $req->fetchAll(PDO::FETCH_ASSOC);
    if(empty($formations)) {
        sendJSON([
            "code" => 404,
            "message" => "Aucune formation trouvée"
        ]);
    } else {
        sendJSON($formations);
    }
    $req->closeCursor();
}

function getFormationByCategorie($categorie) {
    $pdo = getConnexion();
   
    $req = "SELECT  f.id, f.titre as titre_formation, f.description, f.image, c.titre as titre_categorie FROM formation f INNER JOIN categorie c ON f.categorie_id = c.id WHERE c.titre = :categorie";
    $req = $pdo->prepare($req);
    $req->bindValue(":categorie", $categorie, PDO::PARAM_STR);
    $req->execute();
    $formations = $req->fetchAll(PDO::FETCH_ASSOC);
    if(empty($formations)) {
        sendJSON([
            "code" => 404,
            "message" => "Aucune formation trouvée pour cette catégorie"
        ]);
    } else {    
        sendJSON($formations);
    }
    $req->closeCursor();
}

function getFormationById($id) {
    $pdo = getConnexion();

    $req= "SELECT  f.id, f.titre as titre_formation, f.description, f.image, c.titre as titre_categorie FROM formation f INNER JOIN categorie c ON f.categorie_id = c.id WHERE f.id = :id";
    $req = $pdo->prepare($req); 
    $req->bindParam(":id", $id, PDO::PARAM_INT);
    $req->execute();
    $formation = $req->fetch(PDO::FETCH_ASSOC);
    if(!$formation) {
        sendJSON([
            "code" => 404,
            "message" => "Formation non trouvée"
            ]);
    } else {
        sendJSON($formation);
    }
    $req->closeCursor();

    
}


function addFormation($titre, $description, $image, $categorie_id) {
    $pdo = getConnexion();

    $req = "INSERT INTO formation (titre, description, image, categorie_id) VALUES (:titre, :description, :image, :categorie_id)";
    $req = $pdo->prepare($req);
    $req->bindValue(":titre", htmlspecialchars($titre), PDO::PARAM_STR);
    $req->bindValue(":description", htmlentities($description), PDO::PARAM_STR);
    $req->bindValue(":image", htmlentities($image), PDO::PARAM_STR);
    $req->bindValue(":categorie_id", htmlentities($categorie_id), PDO::PARAM_INT);
    $req->execute();
    if($req->rowCount() == 0) {
        sendJSON([
            "code" => 500,
            "message" => "Erreur lors de l'ajout de la formation"
        ]);
    } else {
        sendJSON([
            "code" => 201,
            "message" => "Formation ajoutée avec succès"
        ]);
    }
    $req->closeCursor();
}

function putFormation($id, $titre, $description, $image, $categorie_id) {
    $pdo = getConnexion();

    var_dump($id, $titre, $description, $image, $categorie_id);

    $req = "UPDATE formation SET titre = :titre, description = :description, image = :image, categorie_id = :categorie_id WHERE id = :id";
    $req = $pdo->prepare($req);

    $req->bindValue(":id", htmlspecialchars($id), PDO::PARAM_INT);
    $req->bindValue(":titre", htmlspecialchars($titre), PDO::PARAM_STR);
    $req->bindValue(":description", htmlentities($description), PDO::PARAM_STR);
    $req->bindValue(":image", htmlentities($image), PDO::PARAM_STR);
    $req->bindValue(":categorie_id", htmlentities($categorie_id), PDO::PARAM_INT);

    $req->execute();
    if($req->rowCount() == 0) {
        sendJSON([
            "code" => 500,
            "message" => "Erreur lors de la modification de la formation"
        ]);
    } else {    
        sendJSON([
            "code" => 200,
            "message" => "Formation modifiée avec succès"
        ]);
    }
    $req->closeCursor();
}

function deleteFormation($id) {
    $pdo = getConnexion();

    $req = "DELETE FROM formation WHERE id = :id";
    $req = $pdo->prepare($req);
    $req->bindValue(":id", htmlspecialchars($id), PDO::PARAM_INT);
    $req->execute();
    if($req->rowCount() == 0) {
        sendJSON([
            "code" => 500,
            "message" => "Erreur lors de la suppression de la formation"
        ]);
    } else {    
        sendJSON([
            "code" => 200,
            "message" => "Formation supprimée avec succès"
        ]);
    }   
    $req->closeCursor();
}

function getCategories() {
    $pdo = getConnexion();

    $req = "SELECT * FROM categorie";
    $req = $pdo->prepare($req);
    $req->execute();
    $categories = $req->fetchAll(PDO::FETCH_ASSOC);
    if(empty($categories)) {
        sendJSON([
            "code" => 404,
            "message" => "Aucune catégorie trouvée"
        ]);
    } else {
        sendJSON($categories);
    }
    $req->closeCursor();
}

function getCategorieById($id) {
    $pdo = getConnexion();

    $req = "SELECT * FROM categorie WHERE id = :id";
    $req = $pdo->prepare($req);
    $req->bindValue(":id", htmlspecialchars($id), PDO::PARAM_INT);
    $req->execute();
    $categorie = $req->fetch(PDO::FETCH_ASSOC);
    if(!$categorie) {
        sendJSON([
            "code" => 404,
            "message" => "Catégorie non trouvée"
        ]);
    } else {
        sendJSON($categorie);
    }
    $req->closeCursor();
}

function getConnexion() {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "boomform";
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        // set the PDO error mode to exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}

function sendJSON($data) {
    header("Content-Type: application/json");
    echo json_encode($data);
}