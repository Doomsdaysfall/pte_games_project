<?php

namespace Controllers;

use Models\RPSMoves;
use PDOException;
use Repositories\GameResultsRepository;
use Services\GameResultsService;
use Services\GameResultsServiceInterface;
use Services\RPSGameService;
use Services\RPSGameServiceInterface;

class GamesController extends BaseController
{
    private GameResultsServiceInterface $gameResultsService;
    private RPSGameServiceInterface $rPSGameService;
    private const RPSGAMEID = 2;

    public function __construct()
    {
        $repository = new GameResultsRepository();
        $this->gameResultsService = new GameResultsService($repository);
        $this->rPSGameService = new RPSGameService();        
    }

    private function getLoggedInUserId(): int
    {
        if(!isset($_SESSION['userId'])){
            header('Location: '.BASE_URL.'login'); exit;
        }
        return $_SESSION['userId'];
    }

    public function rPSShow (): void
    {
        $this->getLoggedInUserId();
        $this->renderView('rps');
    }

    public function rPSPlay(): void
    {
        $playerId = $this->getLoggedInUserId();
        $playerChoice=trim($_POST['move']??'');
        $playerMove = RPSMoves::tryFrom($playerChoice);
        if($playerMove===null){
            $this->renderView('rps',['errorMessage'=>"Please pick a valid move."]);return;
        }
        $cpMove = $this->rPSGameService->rPSCpMove();
        $result = $this->rPSGameService->rPSResolve($playerMove,$cpMove);
        $notice=null;
        try{
            $this->gameResultsService->saveResult($playerId,self::RPSGAMEID,$result); 

        }catch(PDOException $e){
            error_log($e->getMessage());
            $notice='Apoligies, we werent able to save this result.';
        }
<<<<<<< HEAD
        $this->renderView('results',['failedSave'=>$notice,'playerMove'=>$playerMove->value,
            'cpMove'=>$cpMove->value,'result'=>$result->value,'fromURL'=>'rps','game'=>"Rock Paper Scissors"]);
        
    }
    
}