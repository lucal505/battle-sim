<?php

namespace BattleGame\Battle;

// keeps one turn details
class TurnResult
{
    public function __construct(
        public readonly int     $turn,
        public readonly string  $attackerName,
        public readonly string  $defenderName,
        public readonly bool    $missed,
        public readonly int     $baseDamage,
        public readonly int     $finalDamage,
        public readonly ?string $attackSkillUsed,
        public readonly ?string $defenceSkillUsed,
        public readonly int     $attackerHealthAfter,
        public readonly int     $defenderHealthAfter,
    ) {}

    public function toArray(): array
    {
        return [
            'turn'              => $this->turn,
            'attacker'          => $this->attackerName,
            'defender'          => $this->defenderName,
            'missed'            => $this->missed,
            'baseDamage'        => $this->baseDamage,
            'finalDamage'       => $this->finalDamage,
            'attackSkill'       => $this->attackSkillUsed,
            'defenceSkill'      => $this->defenceSkillUsed,
            'attackerHealth'    => $this->attackerHealthAfter,
            'defenderHealth'    => $this->defenderHealthAfter,
        ];
    }
}
