<?php

namespace Models;

enum GTNResponses: string
{
    case Low ='Too low';
    case High = 'Too high';
    case Correct = 'win';
    case Lose = 'lose';  
}