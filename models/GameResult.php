<?php

namespace Models;

enum GameResult: string 
{
    case Win ='win';
    case Lose ='lose';
    case Draw = 'draw';
}
