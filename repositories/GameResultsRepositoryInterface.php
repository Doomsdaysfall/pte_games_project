<?php

namespace Repositories;

use Models\GameResults;

interface GameResultsRepositoryInterface
{
    public function insert(GameResults $result):bool;
    public function leaderBoard(int $gameId) : array ; 
}