<?php

declare(strict_types=1);

namespace TennisGame;

class TennisGame2 implements TennisGame
{
    private int $playerOnePoint = 0;

    private int $playerTwoPoint = 0;

    private string $playerOneResult = '';

    private string $playerTwoResult = '';

    public function __construct(
        private string $playerOneName,
        private string $playerTwoName
    ) {
    }

    public function getScore(): string
    {
        $score = '';
        if ($this->playerOnePoint === $this->playerTwoPoint) {
            return $this->mapScores($this->playerOnePoint, true);
        }

        if($this->playerOnePoint >= 4 || $this->playerTwoPoint >= 4){
            $diff = abs($this->playerOnePoint - $this->playerTwoPoint);
            if($diff >= 2){
                if($this->playerOnePoint > $this->playerTwoPoint){
                    return 'Win for player1';
                } 
                return 'Win for player2';
            }
            if($this->playerOnePoint > $this->playerTwoPoint){
                return 'Advantage player1';
            } 
            return 'Advantage player2';

        }

        return "{$this->mapScores($this->playerOnePoint)}-{$this->mapScores($this->playerTwoPoint)}";

    }

    public function wonPoint(string $player): void
    {
        if ($player === 'player1') {
            $this->P1Score();
        } else {
            $this->P2Score();
        }
    }

    private function SetP1Score(int $number): void
    {
        for ($i = 0; $i < $number; $i++) {
            $this->P1Score();
        }
    }

    private function SetP2Score(int $number): void
    {
        for ($i = 0; $i < $number; $i++) {
            $this->P2Score();
        }
    }

    private function P1Score(): void
    {
        $this->playerOnePoint++;
    }

    private function P2Score(): void
    {
        $this->playerTwoPoint++;
    }

    private function mapScores(int $score, $areEquals = false)
    {
        switch($score){
            case 0: 
                if($areEquals)
                    return 'Love-All';
                return 'Love';
            case 1: 
                if($areEquals) 
                    return 'Fifteen-All';
                return 'Fifteen';
            case 2: 
                if($areEquals) 
                    return 'Thirty-All';
                return 'Thirty';
            case 3: 
                if($areEquals) 
                    return 'Deuce'; 
                return 'Forty';
            case 4: 
                if($areEquals) 
                    return 'Deuce';
            default: 
                if($areEquals)
                    return 'Deuce';
        }
    }
}
