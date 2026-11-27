<?php

namespace Services;

use Models\GTNResponses;

interface GTNGameServiceInterface{
    public function guessResults(int $number,int $guess,int $total):GTNResponses;
    public function generateNumber():int;
}