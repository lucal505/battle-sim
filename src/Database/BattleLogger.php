<?php

namespace BattleGame\Database;

use BattleGame\Battle\BattleResult;
use PDO;

class BattleLogger
{
    private PDO $pdo;

    public function __construct(string $dbPath)
    {
        $this->pdo = new PDO('sqlite:' . $dbPath);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->migrate();
    }

    private function migrate(): void
    {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS battles (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                fought_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
                winner      TEXT,
                reason      TEXT,
                total_turns INTEGER,
                hero_stats  TEXT,
                monster_stats TEXT,
                turns_log   TEXT
            )
        ");
    }

    public function log(BattleResult $result): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO battles (winner, reason, total_turns, hero_stats, monster_stats, turns_log)
            VALUES (:winner, :reason, :total_turns, :hero_stats, :monster_stats, :turns_log)
        ");

        $stmt->execute([
            ':winner'       => $result->winner,
            ':reason'       => $result->reason,
            ':total_turns'  => $result->totalTurns,
            ':hero_stats'   => json_encode($result->heroStats),
            ':monster_stats' => json_encode($result->monsterStats),
            ':turns_log'    => json_encode(array_map(fn($t) => $t->toArray(), $result->turns)),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function getHistory(int $limit = 20): array
    {
        $stmt = $this->pdo->prepare("
            SELECT id, fought_at, winner, reason, total_turns
            FROM battles
            ORDER BY id DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBattle(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM battles WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) return null;

        $row['hero_stats']    = json_decode($row['hero_stats'], true);
        $row['monster_stats'] = json_decode($row['monster_stats'], true);
        $row['turns_log']     = json_decode($row['turns_log'], true);

        return $row;
    }
}
