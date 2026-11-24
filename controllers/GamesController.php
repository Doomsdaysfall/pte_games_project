<?php

namespace Controllers;

use Repositories\GameResultsRepository;
use Services\GameResultsService;
use Services\GameResultsServiceInterface;

class GamesController extends BaseController
{
    private GameResultsServiceInterface $gameResultsService;

    public function __construct()
    {
        $repository = new GameResultsRepository();
        $this->gameResultsService = new GameResultsService($repository);        
    }

    
}