<?php
require_once "api.php";

try {
    if(!empty($_GET['demande'])) {

        $url = htmlentities($_GET['demande']);
        $url = explode("/", filter_var($_GET['demande'], FILTER_SANITIZE_URL));
        
        switch($url[0]) {

            case "formation":
                if($_SERVER['REQUEST_METHOD'] === "POST") {
                    header("Content-Type: application/json; charset=UTF-8");

                    if(!$_SERVER['CONTENT_TYPE'] === "application/json") {
                        http_response_code(415);
                        sendJSON(["message" => "Le format de données n'est pas supporté, utilisez le format JSON"]);
                    }
                    $json = file_get_contents("php://input");
                    $data = json_decode($json, true);
                    addFormation($data["titre"], $data["description"], $data["image"], $data["categorie_id"]);
                    break;
                }elseif($_SERVER['REQUEST_METHOD'] === "PUT") {
                    header("Content-Type: application/json; charset=UTF-8");
                    if(!$_SERVER['CONTENT_TYPE'] === "application/json") {
                        http_response_code(415);
                        sendJSON(["message" => "Le format de données n'est pas supporté, utilisez le format JSON"]);
                    }
                    if(empty($url[1])) {
                        http_response_code(400);
                        sendJSON(["message" => "L'id de la formation est manquant"]);

                    }

                    
                    $json = file_get_contents("php://input");
                    $data = json_decode($json, true);
                    break;
                    
                    putFormation($url[1], $data["titre"], $data["description"], $data["image"], $data["categorie_id"]);
                }elseif($_SERVER['REQUEST_METHOD'] === "DELETE") {
                    header("Content-Type: application/json; charset=UTF-8");

                    if(!$_SERVER['CONTENT_TYPE'] === "application/json") {
                        http_response_code(415);
                        sendJSON(["message" => "Le format de données n'est pas supporté, utilisez le format JSON"]);
                    }
                    if(empty($url[1])) {
                        http_response_code(400);
                        sendJSON(["message" => "L'id de la formation est manquant"]);
                    }

                    $json = file_get_contents("php://input");
                    $data = json_decode($json, true);
                    deleteFormation($url[1]);
                    break;

                }elseif($_SERVER['REQUEST_METHOD'] === "GET") {
                    
                   if(empty($url[1])) {
                        getFormations();

                    } else {
                        if(is_numeric($url[1])) {
                            getFormationById(htmlspecialchars($url[1]));
                        
                        } else {
                            http_response_code(400);
                            sendJSON(["message" => "L'id de la formation doit être un nombre entier ou une chaîne de caractères"]);
                    }

                    break;

                }

            } case "categorie":
                if($_SERVER['REQUEST_METHOD'] === "GET") {

                    if(empty($url[1])) {
                        getCategories();
                    }  elseif(!empty($url[1]) && !empty($url[1]) && $url[2] === "formations") {
                        getFormationByCategorie($url[1]);
                    } elseif(!empty($url[1])) {
                        getCategorieById($url[1]);
                    
                    }else {
                        http_response_code(400);
                        sendJSON(["message" => "L'id de la catégorie est manquant"]);
                    }
                    
                

                    break;
                }
                
            default:
                http_response_code(404);
                sendJSON(["message" => "La demande n'est pas valide, vérifiez l'url"]);
            
        }
    }else{
        
        http_response_code(400);
        sendJSON(["message" => "Probleme de récupération de données"]);
    }
    
}catch(Exception $e) {
    
    $erreur = [
        "message" => $e->getMessage(),
        "code" => $e->getCode()
    ];
    sendJSON($erreur);
}






