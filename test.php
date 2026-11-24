<?php

require_once 'autoloader.php';

use Models\RPSMoves;

var_dump(RPSMoves::Rock->beats(RPSMoves::Scissors));
var_dump(RPSMoves::Rock->beats(RPSMoves::Paper));
