<?php

namespace App\Enums;

enum PosPaymentStatus: int
{
    case PENDING = 1;
    case SUCCESS = 2;
}
