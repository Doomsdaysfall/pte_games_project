<?php

namespace Models;

enum RPSMoves: string
{
    case Rock ='rock';
    case Paper = 'paper';
    case Scissors = 'scissors';

    public function beats(RPSMoves $other): bool{
        return match($this){
            RPSMoves::Rock => RPSMoves::Scissors ,
            RPSMoves::Scissors => RPSMoves::Paper,
            RPSMoves::Paper => RPSMoves::Rock
        } === $other;

        
    }
}