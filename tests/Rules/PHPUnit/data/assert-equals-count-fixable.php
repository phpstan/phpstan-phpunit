<?php // lint >= 8.0

declare(strict_types=1);

namespace AssertEqualsWithCountFix;

use ArrayObject;
use PHPUnit\Framework\TestCase;

class Foo extends TestCase
{

	/**
	 * @param array<int> $array
	 * @param ArrayObject<int, int> $countable
	 */
	public function doFoo(array $array, ArrayObject $countable): void
	{
		$this->assertEquals(5, count($array));
		$this->assertEquals(5, $countable->count(), 'message');
		self::assertEquals(count($array), count($countable));
		$this->assertEquals(expected: 5, actual: count($array));
		$this->assertEquals(5, count($array, COUNT_NORMAL));
	}

}
