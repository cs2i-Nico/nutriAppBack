<?php

namespace App\Enum;

enum Objectif: string
{
    case SECHE = 'seche';
    case MAINTIEN = 'maintien';
    case PRISE_MASSE = 'prise_masse';
}