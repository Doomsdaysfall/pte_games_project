<?php

namespace Services;
use Models\GTNResponses;
use Override;

class GTNGameService implements GTNGameServiceInterface{


	public function generateNumber(): int
    {
        return random_int(1,1000);      
    }

    public function guessResults(int $number,int $guess,int $total): GTNResponses{
       
        if($guess == $number){
            return GTNResponses::Correct;
        }
        if($total>12){
            return GTNResponses::Lose;
        }elseif ($guess<$number){
            return GTNResponses::Low;
        }else{
            return GTNResponses::High;
        }   
    }
}