<?php

namespace App\Enums;

enum PaymentMethod: int
{
    case AYAPAY = 1;
    case KBZPAY = 2;
    case CBPAY = 3;
}
