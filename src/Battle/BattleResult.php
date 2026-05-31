<?php

namespace BattleGame\Battle;

// summary of a battle
class BattleResult
{
    public function __construct(
        public readonly ?string      $winner,          // null = draw
        public readonly string       $reason,          // end condition
        public readonly int          $totalTurns,
        public readonly array        $heroStats,
        public readonly array        $monsterStats,
        public readonly array        $turns,
    ) {}

    public function toArray(): array
    {
        return [
            'winner'       => $this->winner,
            'reason'       => $this->reason,
            'totalTurns'   => $this->totalTurns,
            'heroStats'    => $this->heroStats,
            'monsterStats' => $this->monsterStats,
            'turns'        => array_map(fn(TurnResult $t) => $t->toArray(), $this->turns),
        ];
    }
}
