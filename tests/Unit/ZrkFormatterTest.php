<?php

namespace Tests\Unit;

use App\Support\ZrkFormatter;
use PHPUnit\Framework\TestCase;

class ZrkFormatterTest extends TestCase
{
    public function test_formats_zrk_amounts_with_five_fraction_digits(): void
    {
        $this->assertSame('0.00000', ZrkFormatter::format(0));
        $this->assertSame('12,345.67890', ZrkFormatter::format(12345.6789));
    }
}
