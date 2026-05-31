<?php

namespace BattleGame\Skills;

abstract class AbstractSkill
{
    public function __construct(protected float $chance) {}

    abstract public function getName(): string;
    abstract public function getDescription(): string;
    abstract public function applyEffect(int $damage): int;

    public function triggers(): bool
    {
        return (mt_rand(0, 100) / 100) < $this->chance;
    }
}
