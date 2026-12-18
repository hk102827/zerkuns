<?php

namespace App\Services;

use RuntimeException;

/** Error whose message is safe to show to the customer. */
class PayGateException extends RuntimeException
{
}
