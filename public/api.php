<?php

require_once __DIR__ . '/../autoload.php';

use BattleGame\Entities\Hero;
use BattleGame\Entities\Monster;
use BattleGame\Battle\BattleEngine;
use BattleGame\Database\BattleLogger;

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$dbPath = __DIR__ . '/../logs/battles.sqlite';
$logger = new BattleLogger($dbPath);

$action = $_GET['action'] ?? 'battle';

try {
    switch ($action) {
        // starts a new battle
        case 'battle':
            $hero    = Hero::create();
            $monster = Monster::create();
            $engine  = new BattleEngine();
            $result  = $engine->run($hero, $monster);
            $id      = $logger->log($result);

            echo json_encode([
                'success'   => true,
                'battleId'  => $id,
                'result'    => $result->toArray(),
            ]);
            break;

        // fetch battle history
        case 'history':
            $limit   = min((int) ($_GET['limit'] ?? 10), 100);
            $history = $logger->getHistory($limit);
            echo json_encode([
                'success' => true,
                'history' => $history
            ]);
            break;

        // fetch single battle detail
        case 'detail':
            $id     = (int) ($_GET['id'] ?? 0);
            $battle = $logger->getBattle($id);

            if ($battle === null) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'error' => 'Battle not found.'
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'battle' => $battle
                ]);
            }
            break;

        default:
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Unknown action.'
            ]);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
