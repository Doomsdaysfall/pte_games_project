<?php

namespace Repositories;

use Database\Database;
use Models\GameResults;
use PDO;

class GameResultsRepository implements GameResultsRepositoryInterface
{
    public function insert(GameResults $gameResult) : bool 
    {
        $query = "INSERT INTO game_results (user_id, game_id, result) VALUES(:userId,:gameId,:result)";
        $params = [':userId' => $gameResult -> getUserId(),
                    ':gameId'=> $gameResult->getGameId(),
                    ':result'=>$gameResult->getResult()->value];
        return Database::executeQuery($query,$params)->rowCount()>0;
    }
}