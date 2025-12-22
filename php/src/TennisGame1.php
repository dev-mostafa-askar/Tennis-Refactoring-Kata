<?php

declare(strict_types=1);

namespace TennisGame;

class TennisGame1 implements TennisGame
{
    private int $player1Score = 0;

    private int $player2Score = 0;

    public function __construct(
        private string $player1Name,
        private string $player2Name
    ) {
    }

    public function wonPoint(string $playerName): void
    {
        if ($playerName === $this->player1Name) {
            $this->player1Score++;
            return;
        }

        $this->player2Score++;
    }

    public function getScore(): string
    {
        return match (true) {
            $this->player1Score === $this->player2Score => $this->equalScore(),
            $this->player1Score >= 4 || $this->player2Score >= 4 => $this->advantageOrWin(),
            default => $this->scoreDescription(),
        };
    }

    private function equalScore(): string 
    {
        return match ($this->player1Score) {
                0 => 'Love-All',
                1 => 'Fifteen-All',
                2 => 'Thirty-All',
                default => 'Deuce',
            };
    }

    private function advantageOrWin(): string
    {
        $minusResult = $this->player1Score - $this->player2Score;
        return match (true) {
            $minusResult === 1  => 'Advantage ' . $this->player1Name,
            $minusResult === -1 => 'Advantage ' . $this->player2Name,
            $minusResult >= 2   => 'Win for ' . $this->player1Name,
            default => 'Win for ' . $this->player2Name,
        };
    }


    private function scoreDescription(): string
    {
        return $this->describeScore($this->player1Score) . '-' . $this->describeScore($this->player2Score);
    }

    private function describeScore(int $score): string
    {
        return match($score){
            0 => 'Love',
            1 => 'Fifteen',
            2 => 'Thirty',
            3 => 'Forty',
            default => throw new \InvalidArgumentException('Invalid score value'),
        };
    }
}
