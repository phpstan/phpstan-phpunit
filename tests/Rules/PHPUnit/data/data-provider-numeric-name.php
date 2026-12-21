<?php declare(strict_types=1);

namespace NumericDataProviderName;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
	#[DataProvider('123')]
	public function testExample(): void
	{
	}

	#[DataProvider('01')]
	public function testLeadingZero(): void
	{
	}

	/**
	 * @dataProvider 456
	 */
	public function testAnnotation(): void
	{
	}

	#[DataProvider('0')]
	public function testZero(): void
	{
	}

	#[DataProvider('-1')]
	public function testNegative(): void
	{
	}

	#[DataProvider('9223372036854775808')]
	public function testPositiveOverflow(): void
	{
	}

	#[DataProvider('-9223372036854775809')]
	public function testNegativeOverflow(): void
	{
	}
}
