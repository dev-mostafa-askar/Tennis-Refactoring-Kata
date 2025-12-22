<?php

declare(strict_types=1);

namespace TennisGame;

class TennisGame1 implements TennisGame
{
    private int $m_score1 = 0;

    private int $m_score2 = 0;

    public function __construct(
        private string $player1Name,
        private string $player2Name
    ) {
    }

    public function wonPoint(string $playerName): void
    {
        if ($playerName === $this->player1Name) {
            $this->m_score1++;
            return;
        }

        $this->m_score2++;
    }

    public function getScore(): string
    {
        $score = '';
        if ($this->m_score1 === $this->m_score2) {
            return $this->equalScore();
        } elseif ($this->m_score1 >= 4 || $this->m_score2 >= 4) {
            return $this->advantageOrWin();
        } 
        return $this->scoreDescription();
    }

    private function equalScore(): string 
    {
        return match ($this->m_score1) {
                0 => 'Love-All',
                1 => 'Fifteen-All',
                2 => 'Thirty-All',
                default => 'Deuce',
            };
    }

    private function advantageOrWin(): string
    {
        $minusResult = $this->m_score1 - $this->m_score2;
        if ($minusResult === 1) {
            return 'Advantage ' . $this->player1Name;
        } elseif ($minusResult === -1) {
            return 'Advantage ' . $this->player2Name;
        } elseif ($minusResult >= 2) {
            return 'Win for ' . $this->player1Name;
        }
        return 'Win for ' . $this->player2Name;
    }


    private function scoreDescription(): string
    {
        return $this->describeScore($this->m_score1) . '-' . $this->describeScore($this->m_score2);
    }

    private function describeScore(int $score): string
    {
        return match($score){
            0 => 'Love',
            1 => 'Fifteen',
            2 => 'Thirty',
            3 => 'Forty'
        };
    }
}
