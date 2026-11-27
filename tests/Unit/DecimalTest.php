<?php

declare(strict_types=1);

namespace Lopescte\NfseNacional\Tests\Unit;

use InvalidArgumentException;
use Lopescte\NfseNacional\Value\Decimal;
use PHPUnit\Framework\TestCase;

final class DecimalTest extends TestCase
{
    public function testPreservesExactDecimalString(): void
    {
        self::assertSame('0001.20', (string) new Decimal('0001.20'));
    }

    public function testRejectsFloatStyleWithWrongScale(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Decimal('1.2');
    }
}

