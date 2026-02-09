<?php

namespace App\Infrastructure\Controller;

abstract class AbstractController
{
    protected function getInput(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }

    protected function jsonResponse(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        if ($data !== null) {
            echo json_encode($data);
        }
        if (getenv('APP_ENV') === 'test' || defined('PHPUNIT_COMPOSER_INSTALL')) {
            return; 
        }

        exit;
    }

    protected function noContent(): void
    {
        http_response_code(204);
        
        if (defined('PHPUNIT_RUNNING') || defined('PHPUNIT_COMPOSER_INSTALL')) {
            return;
        }
        exit;
    }
}