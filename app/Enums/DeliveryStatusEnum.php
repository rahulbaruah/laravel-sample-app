<?php
declare(strict_types=1);

namespace App\Enums;

enum DeliveryStatusEnum: string
{
    case Inprocess = 'inprocess';
    case Inproduction = 'inproduction';
    case Packed = 'packed';
    case Booked = 'booked';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';
    case ReturnInitiated = 'return_initiated';
    case ReturnInprocess = 'return_inprocess';
    case Returned = 'returned';
}
