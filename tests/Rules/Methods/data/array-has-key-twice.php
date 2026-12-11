<?php declare(strict_types = 1);

namespace ArrayHasKeyTwice;

use PHPUnit\Framework\TestCase;

class FooTest extends TestCase
{

	/**
	 * @param array<mixed> $response
	 */
	public function doFoo(array $response): void
	{
		self::assertArrayHasKey('price', $response);
		$price = $response['price'];

		self::assertArrayHasKey('netPrice', $price);
		self::assertArrayHasKey('totalPrice', $price);
		self::assertArrayNotHasKey('listPrice', $price);
	}

}
