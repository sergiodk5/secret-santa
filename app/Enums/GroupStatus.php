<?php

namespace App\Enums;

enum GroupStatus: string
{
    case Open = 'open';
    case Drawn = 'drawn';
    case Revealed = 'revealed';
}
