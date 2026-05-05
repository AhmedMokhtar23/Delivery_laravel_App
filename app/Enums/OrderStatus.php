<?php

namespace App\Enums;

enum OrderStatus: string
{
    case New = 'new';
    case Picked = 'picked';
    case Paused = 'paused';
    case Moving = 'moving';
    case Dropped = 'dropped';
}