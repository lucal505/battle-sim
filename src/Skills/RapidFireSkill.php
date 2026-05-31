<?php

namespace BattleGame\Skills;

class RapidFireSkill extends AbstractSkill
{
    public function __construct()
    {
        parent::__construct(0.15);
    }

    public function getName(): string
    {
        return 'Rapid Fire';
    }

    public function getDescription(): string
    {
        return 'Strikes twice — damage is doubled!';
    }

    public function applyEffect(int $damage): int
    {
        return $damage * 2;
    }
}
