<?php

namespace App\Infrastructure;

use App\Application\Logger\LoggerInterface;

class Logger implements LoggerInterface
{
    private string $logFile;

    public function __construct() 
    {
        // On définit le chemin vers le dossier logs (remonte de 2 niveaux depuis Infrastructure)
        $dir = __DIR__ . '/../../logs';

        // Si le dossier n'existe pas, on tente de le créer
        if (!is_dir($dir)) {
            // mkdir avec 'true' crée toute l'arborescence si nécessaire
            // Le @ permet d'éviter un Warning PHP si les droits sont insuffisants
            @mkdir($dir, 0775, true); 
        }

        $this->logFile = $dir . '/app.log';
    }

    /**
     * Méthode générique pour écrire dans le fichier
     */
    public function log(string $level, string $message, array $context = []): void 
    {
        $date = (new \DateTime())->format('Y-m-d H:i:s');
        
        // On formate le contexte (ID, slug, erreur SQL) en JSON pour plus de clarté
        $contextStr = !empty($context) ? ' | Context: ' . json_encode($context, JSON_UNESCAPED_UNICODE) : '';
        
        $line = sprintf("[%s] [%s] %s%s%s", $date, $level, $message, $contextStr, PHP_EOL);

        // On écrit à la fin du fichier. Si le fichier n'existe pas, il est créé.
        @file_put_contents($this->logFile, $line, FILE_APPEND);
    }

    // --- Raccourcis pratiques ---

    public function info(string $message, array $context = []): void 
    {
        $this->log('INFO', $message, $context);
    }

    public function warning(string $message, array $context = []): void 
    {
        $this->log('WARNING', $message, $context);
    }

    public function error(string $message, array $context = []): void 
    {
        $this->log('ERROR', $message, $context);
    }
}