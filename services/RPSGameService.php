<?php

namespace Services;

use Models\GameResult;
use Models\RPSMoves;

class RPSGameService implements RPSGameServiceInterface
{
    
    private  function rPSCpMove(): RPSMoves
    {
        $movesArray=RPSMoves::cases();
        $move = random_int(0,count($movesArray)-1);
        return $movesArray[$move]; 
    }

    
    public function rPSResolve(RPSMoves $playerMove): GameResult
    {
        $cPMove = rPSCpMove();
    }
}