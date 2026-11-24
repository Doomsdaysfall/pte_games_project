<?php

namespace Models;

use DateTime;

class GameResults
{
    private ?int $id;
    private int $userId;
    private int $gameId;
    private GameResult $result;
    private ?DateTime $playedAt;

    public function __construct(?int $id, int $userId, int $gameId, GameResult $result, ?DateTime $playedAt = null)
    {
        $this -> id=$id;
        $this -> userId = $userId;
        $this -> gameId = $gameId;
        $this -> result = $result;
        $this -> playedAt = $playedAt;
    }

    public static function fromArray(array $data): GameResults
    {
        $id = $data['id'] ?? null;
        $userId = $data['user_id'];
        $gameId = $data['game_id'];
        $result = GameResult::from($data['result']);
        $playedAt = isset($data['played_at']) ? new DateTime($data['played_at']) : null;
        return new GameResults($id, $userId, $gameId, $result,$playedAt);
    }

    public function getId() : ?int 
    {
        return $this -> id;
    }
    
    public function getUserId() : int 
    {
        return $this -> userId;
    }

    public function getGameId() : int 
    {
        return $this -> gameId;
    }
    
    public function getResult() : GameResult 
    {
        return $this -> result;
    }
    
    public function getPlayedAt() : ?DateTime 
    {
        return $this -> playedAt;
    }
}