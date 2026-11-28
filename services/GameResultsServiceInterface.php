<?php

namespace Services;

use Models\GameResult;

interface GameResultsServiceInterface
{
    public function saveResult(int $userId,int $gameId,GameResult $result):bool;
    public function leaderboard(int $gameId): array;
}