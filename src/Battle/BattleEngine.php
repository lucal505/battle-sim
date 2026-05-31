<?php

namespace BattleGame\Battle;

use BattleGame\Entities\Entity;

// game logic

class BattleEngine
{
    public const MAX_TURNS = 15;

    private array $turns = [];

    public function run(Entity $hero, Entity $monster): BattleResult
    {
        // get initial stats
        $heroStats    = $hero->toArray();
        $monsterStats = $monster->toArray();

        [$attacker, $defender] = $this->determineFirstAttacker($hero, $monster);

        for ($turn = 1; $turn <= self::MAX_TURNS; $turn++) {
            $this->turns[] = $this->executeTurn($turn, $attacker, $defender);

            // check if defender died after each attack
            if (!$defender->isAlive()) {
                return new BattleResult(
                    winner:       $attacker->getName(),
                    reason:       "{$defender->getName()} has been defeated!",
                    totalTurns:   $turn,
                    heroStats:    $heroStats,
                    monsterStats: $monsterStats,
                    turns:        $this->turns,
                );
            }

            // swap roles
            [$attacker, $defender] = [$defender, $attacker];
        }

        // max rounds reached, translates hp into points
        $heroHpPct    = $hero->getHealth() / $hero->getMaxHealth();
        $monsterHpPct = $monster->getHealth() / $monster->getMaxHealth();

        if ($heroHpPct > $monsterHpPct) {
            $winner = $hero->getName();
            $reason = 'Maximum rounds reached — ' . $hero->getName() . ' has more HP remaining.';
        } elseif ($monsterHpPct > $heroHpPct) {
            $winner = $monster->getName();
            $reason = 'Maximum rounds reached — ' . $monster->getName() . ' has more HP remaining.';
        } else {
            $winner = null;
            $reason = 'Maximum rounds reached — both fighters end with equal HP. It\'s a draw!';
        }

        return new BattleResult(
            winner:       $winner,
            reason:       $reason,
            totalTurns:   self::MAX_TURNS,
            heroStats:    $heroStats,
            monsterStats: $monsterStats,
            turns:        $this->turns,
        );
    }

    // executes one attack
    private function executeTurn(int $turn, Entity $attacker, Entity $defender): TurnResult
    {
        // check if defender dodges
        if ($defender->isLucky()) {
            return new TurnResult(
                turn:               $turn,
                attackerName:       $attacker->getName(),
                defenderName:       $defender->getName(),
                missed:             true,
                baseDamage:         0,
                finalDamage:        0,
                attackSkillUsed:    null,
                defenceSkillUsed:   null,
                attackerHealthAfter: $attacker->getHealth(),
                defenderHealthAfter: $defender->getHealth(),
            );
        }

        // get skills for this round
        $attackSkill  = $attacker->resolveAttackSkill();
        $defenceSkill = $defender->resolveDefenceSkill();

        // get base damage
        $baseDamage  = max(0, $attacker->getStrength() - $defender->getDefence());
        $finalDamage = $baseDamage;

        // apply attack skill
        if ($attackSkill !== null) {
            $finalDamage = $attackSkill->applyEffect($finalDamage);
        }

        // apply defense skill
        if ($defenceSkill !== null) {
            $finalDamage = $defenceSkill->applyEffect($finalDamage);
        }

        // apply damage on defender
        $defender->takeDamage($finalDamage);

        return new TurnResult(
            turn:               $turn,
            attackerName:       $attacker->getName(),
            defenderName:       $defender->getName(),
            missed:             false,
            baseDamage:         $baseDamage,
            finalDamage:        $finalDamage,
            attackSkillUsed:    $attackSkill?->getName(),
            defenceSkillUsed:   $defenceSkill?->getName(),
            attackerHealthAfter: $attacker->getHealth(),
            defenderHealthAfter: $defender->getHealth(),
        );
    }

    // if speed is equal then use luck as a tie-breaker
    private function determineFirstAttacker(Entity $hero, Entity $monster): array
    {
        if ($hero->getSpeed() > $monster->getSpeed()) {
            return [$hero, $monster];
        }

        if ($monster->getSpeed() > $hero->getSpeed()) {
            return [$monster, $hero];
        }

        // equal speed
        return $hero->getLuck() >= $monster->getLuck()
            ? [$hero, $monster]
            : [$monster, $hero];
    }
}
