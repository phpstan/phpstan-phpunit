<?php declare(strict_types = 1);

namespace AssertEqualsWithCount;

use ArrayObject;
use PHPUnit\Framework\Assert;
use PHPUnit\Framework\TestCase;

class Foo extends TestCase
{

	/**
	 * @param array<int> $array
	 * @param array<array<int>> $nested
	 * @param ArrayObject<int, int> $countable
	 * @param array{array<array<int>>, 1} $args
	 */
	public function doFoo(array $array, array $nested, ArrayObject $countable, ?int $nullableInt, array $args): void
	{
		$this->assertEquals(5, count($array));
		$this->assertEquals(5, $countable->count());
		self::AssertEquals(5, count($array));
		Assert::assertEquals(5, count($array), 'message');
		$this->assertEquals(5, count($nested, COUNT_NORMAL));

		$this->assertEquals(5, count($nested, COUNT_RECURSIVE)); // OK
		$this->assertEquals(5, count(...$args)); // can be a recursive count
		$this->assertEquals(count($array), 5); // OK
		$this->assertEquals($nullableInt, count($array)); // OK
		$this->assertEquals('5', count($array)); // OK
		$this->assertNotEquals(5, count($array)); // OK
		$this->assertCount(5, $array); // OK
	}

	public function doBar(HasCountMethod $notCountable): void
	{
		$this->assertEquals(5, $notCountable->count()); // assertCount() needs a Countable
	}

}

interface HasCountMethod
{

	public function count(): int;

}
