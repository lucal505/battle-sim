<?php

namespace BattleGame\Entities;

class Monster extends Entity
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

    // random monster instance
    public static function create(string $name = 'Wild Monster'): self
    {
        return new self(
            name:     $name,
            health:   mt_rand(50, 80),
            strength: mt_rand(55, 80),
            defence:  mt_rand(50, 70),
            speed:    mt_rand(40, 60),
            luck:     mt_rand(30, 45) / 100
        );
    }
}
