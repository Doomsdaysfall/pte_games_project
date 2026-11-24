<?php

namespace Services;

use Models\GameResult;
use Models\RPSMoves;

class RPSGameService implements RPSGameServiceInterface
{
    
    public function rPSCpMove(): RPSMoves
    {
        $movesArray=RPSMoves::cases();
        $move = random_int(0,count($movesArray)-1);
        return $movesArray[$move]; 
    }

    
    public function rPSResolve(RPSMoves $playerMove, RPSMoves $cpMove): GameResult
    {
        if($cpMove===$playerMove){
            return GameResult::Draw;
        }elseif($playerMove->beats($cpMove)){
            return GameResult::Win;
        }else{
            return GameResult::Lose;
        }
    }
}