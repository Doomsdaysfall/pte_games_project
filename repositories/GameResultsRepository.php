<?php

namespace Repositories;

use Database\Database;
use Models\GameResults;
use Override;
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

    
    public function leaderBoard(int $gameId): array
    {
        $query = "SELECT `users`.`user_name`,
		            SUM(`game_results`.`result`='win') 	
                    AS wins, COUNT(*) AS played 
	                FROM `game_results` 
	                JOIN `users` ON `game_results`.`user_id` = `users`.`id` 
                    WHERE `game_results`.`game_id`= :gameId 
	                GROUP BY `user_id`, `users`.`user_name` 
                    ORDER BY wins DESC, played ASC , `users`.`user_name` ASC
                    LIMIT 10";
        $params = [':gameId'=> $gameId ];
        return Database::executeQuery($query,$params)->fetchAll(PDO::FETCH_ASSOC);


    }

}