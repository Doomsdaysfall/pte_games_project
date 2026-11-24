<?php

namespace Services;

use Models\GameResult;
use Models\RPSMoves;

interface RPSGameServiceInterface 
{
    public function rPSCpMove(): RPSMoves;
    public function rPSResolve(RPSMoves $playerMove, RPSMoves $cpMove): GameResult;
}