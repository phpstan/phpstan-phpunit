<?php declare(strict_types = 1);

namespace CoverageAttributes;

use DateTime;
use DateTimeInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod as Covers;
use PHPUnit\Framework\TestCase;

#[CoversClass(DateTime::class)]
#[Covers(DateTime::class, 'format')]
#[CoversClass(Missing::class)]
#[CoversClass(DateTimeInterface::class)]
#[Covers(DateTime::class, 'missing')]
#[Covers(methodName: 'format', className: Missing::class)]
class CoverageTest extends TestCase
{
}

#[CoversClass(Missing::class)]
class NotATest
{
}
