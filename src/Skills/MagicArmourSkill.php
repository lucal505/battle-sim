<?php

namespace BattleGame\Skills;

class MagicArmourSkill extends AbstractSkill
{
    public function __construct()
    {
        parent::__construct(0.15);
    }

    public function getName(): string
    {
        return 'Magic Armour';
    }

    public function getDescription(): string
    {
        return 'Magical shield absorbs half the incoming damage!';
    }

    public function applyEffect(int $damage): int
    {
        return (int) ceil($damage / 2);
    }
}
