<?php

namespace BattleGame\Entities;

use BattleGame\Skills\RapidFireSkill;
use BattleGame\Skills\MagicArmourSkill;

class Hero extends Entity
{
    private function __construct(
        string $name,
        int    $health,
        int    $strength,
        int    $defence,
        int    $speed,
        float  $luck
    ) {
        parent::__construct($name, $health, $strength, $defence, $speed, $luck);
    }

    // random hero instance
    public static function create(): self
    {
        $hero = new self(
            name:     'Kratos',
            health:   mt_rand(65, 100),
            strength: mt_rand(75, 90),
            defence:  mt_rand(40, 50),
            speed:    mt_rand(40, 50),
            luck:     mt_rand(10, 20) / 100
        );

        $hero->addAttackSkill(new RapidFireSkill());
        $hero->addDefenceSkill(new MagicArmourSkill());

        return $hero;
    }
}
