<?php

namespace App\Enums;

enum OrderPaymentStatus: int
{
    case PENDING = 1;
    case SUCCESS = 2;
}
