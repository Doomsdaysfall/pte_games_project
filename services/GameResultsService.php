<?php

namespace Services;

use Models\GameResult;
use Models\GameResults;
use Repositories\GameResultsRepositoryInterface;

class GameResultsService implements GameResultsServiceInterface
{
    public function __construct(private GameResultsRepositoryInterface $gameResultsRepository){}

    public function saveResult(int $userId, int $gameId, GameResult $result): bool
    {
        $gameResult = new GameResults(null,$userId,$gameId,$result,null);
            return $this->gameResultsRepository->insert($gameResult);
    }

    public function leaderboard(int $gameId): array
    {
        return $this->gameResultsRepository->leaderBoard($gameId);
    }
}