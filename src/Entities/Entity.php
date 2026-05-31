<?php

namespace BattleGame\Entities;

use BattleGame\Skills\AbstractSkill;

abstract class Entity
{
    protected string $name;
    protected int $health;
    protected int $maxHealth;
    protected int $strength;
    protected int $defence;
    protected int $speed;
    protected float $luck; // 0.0 - 1.0
    protected array $attackSkills = [];
    protected array $defenceSkills = [];

    public function __construct(string $name, int $health, int $strength, int $defence, int $speed, float $luck)
    {
        $this->name     = $name;
        $this->health   = $health;
        $this->maxHealth = $health;
        $this->strength = $strength;
        $this->defence  = $defence;
        $this->speed    = $speed;
        $this->luck     = $luck;
    }

    public function addAttackSkill(AbstractSkill $skill): void
    {
        $this->attackSkills[] = $skill;
    }

    public function addDefenceSkill(AbstractSkill $skill): void
    {
        $this->defenceSkills[] = $skill;
    }

    // returns the active combat skill
    public function resolveAttackSkill(): ?AbstractSkill
    {
        foreach ($this->attackSkills as $skill) {
            if ($skill->triggers()) {
                return $skill;
            }
        }
        return null;
    }

    // returns the active defence skill
    public function resolveDefenceSkill(): ?AbstractSkill
    {
        foreach ($this->defenceSkills as $skill) {
            if ($skill->triggers()) {
                return $skill;
            }
        }
        return null;
    }

    // returns true or false based on character luck
    public function isLucky(): bool
    {
        return (mt_rand(0, 100) / 100) < $this->luck;
    }

    public function takeDamage(int $damage): void
    {
        $this->health = max(0, $this->health - $damage);
    }

    public function isAlive(): bool
    {
        return $this->health > 0;
    }

    // getters
    public function getName(): string     { return $this->name; }
    public function getHealth(): int      { return $this->health; }
    public function getMaxHealth(): int   { return $this->maxHealth; }
    public function getStrength(): int    { return $this->strength; }
    public function getDefence(): int     { return $this->defence; }
    public function getSpeed(): int       { return $this->speed; }
    public function getLuck(): float      { return $this->luck; }

    public function toArray(): array
    {
        return [
            'name'      => $this->name,
            'health'    => $this->health,
            'maxHealth' => $this->maxHealth,
            'strength'  => $this->strength,
            'defence'   => $this->defence,
            'speed'     => $this->speed,
            'luck'      => round($this->luck * 100, 1) . '%',
        ];
    }
}
