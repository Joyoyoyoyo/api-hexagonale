<?php
namespace App\Infrastructure\Authentification;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;

class Authentificator {

    public static function checkAuthentification() {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? null;

        if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            http_response_code(401);
            echo json_encode(["error" => "Token manquant ou mal formé"]);
            exit;
        }

        $jwt = $matches[1];
        $secretKey = (string) getenv('SECRET_KEY');; // La même que lors de la génération

        try {
            // Décodage du token
            $decoded = JWT::decode($jwt, new Key($secretKey, 'HS256'));
            return (array) $decoded; // On retourne les infos de l'utilisateur (id, rôle...)
        } catch (ExpiredException $e) {
            http_response_code(401);
            echo json_encode(["error" => "Token expiré"]);
            exit;
        } catch (\Exception $e) { // Note le \ devant Exception
            http_response_code(401);
            echo json_encode(["error" => "Token invalide : " . $e->getMessage()]);
            exit;
        }
    }
}