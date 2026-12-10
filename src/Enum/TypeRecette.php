<?php

namespace App\Enum;

enum TypeRecette: string
{
    case ENTREE = 'entree';
    case PLAT = 'plat';
    case DESSERT = 'dessert';
}