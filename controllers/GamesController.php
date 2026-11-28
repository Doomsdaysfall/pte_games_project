<?php

namespace Controllers;

use Models\GameResult;
use Models\GTNResponses;
use Models\RPSMoves;
use PDOException;
use Repositories\GameResultsRepository;
use Services\GameResultsService;
use Services\GameResultsServiceInterface;
use Services\GTNGameService;
use Services\GTNGameServiceInterface;
use Services\RPSGameService;
use Services\RPSGameServiceInterface;

class GamesController extends BaseController
{
    private GameResultsServiceInterface $gameResultsService;
    private RPSGameServiceInterface $rPSGameService;
    private const RPSGAMEID = 2;
    private GTNGameServiceInterface $gTNGameService;
    private const GTNGAMEID = 3;

    public function __construct()
    {
        $repository = new GameResultsRepository();
        $this->gameResultsService = new GameResultsService($repository);
        $this->rPSGameService = new RPSGameService();
        $this->gTNGameService = new GTNGameService();        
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
            $notice='Apoloigies, we were not able to save this result.';
        }

        $this->renderView('results',['failedSave'=>$notice,'playerMove'=>"Chose ".$playerMove->value,
            'cpMove'=>"Chose ".$cpMove->value,'result'=>$result->value,'fromURL'=>'rps','game'=>"Rock Paper Scissors"]);
        
    }

    public function gTNShow (): void {
        $this->getLoggedInUserId();
        if(!isset($_SESSION['gtn'])){
            $_SESSION['gtn']=[
                'number'=> $this->gTNGameService->generateNumber(),
                'guesses'=> []
            ];
        }
        
        $this->renderView('gtn');

    }

    public function gTNPlay (): void {
        $playerId = $this->getLoggedInUserId();
        if(!isset($_SESSION['gtn']))
        {
            header('Location: ' .BASE_URL.'gtn');exit;         
        }
        $input = ($_POST['guess']??'');
        $guess = filter_var($input, FILTER_VALIDATE_INT,  [
            'options' => ['min_range' => 1,'max_range'=>1000]
        ]); 
        if ($guess === false){
            $this->renderView('gtn',['errorMessage'=> 
            "'".$input ."' is not a valid number, try something from 1 to 1000"]); return;
        }
        
        $response = $this->gTNGameService->guessResults($_SESSION['gtn']['number'],$guess,count($_SESSION['gtn']['guesses']));
        $notice = null;
        $result = GameResult::tryFrom($response->value);
        $_SESSION['gtn']['guesses'][]=[$guess,$response->value];
        $guesses=$_SESSION['gtn']['guesses'];
        $guessString = implode(", ",array_column($guesses,0));
        $number = $_SESSION['gtn']['number'];
        if ($result!==null){
            try{
                $this->gameResultsService->saveResult($playerId,self::GTNGAMEID,$result);
                }catch(PDOException $e){
                    error_log($e->getMessage());
                    $notice='Apoloigies, we were not able to save this result.';
                }
                unset($_SESSION['gtn']);
                $this->renderView('results',['result'=>$result->value,'cpMove'=> (string)$number,
                    'playerMove'=>$guessString,
                    'fromURL'=>'gtn','game'=>'Guess The Number','notice'=>$notice]);return;
            
        }else{
            
            $this->renderView('gtn',['guess'=>$guess,'response'=>$response->value,'guesses'=>$guessString]);return;
        }

    }

    public function leaderboard(): void
    {   
        $_SESSION['rpsBoard']=$this->gameResultsService->leaderboard(self::GTNGAMEID);
        $_SESSION['gtnBoard']=$this->gameResultsService->leaderboard(self::RPSGAMEID);
        $this->getLoggedInUserId(); 
        $this->renderView('leaderboard');
    }  
}