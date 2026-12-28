<?php // lint >= 8.1

declare(strict_types=1);

namespace AssertEqualsWithCountFirstClassCallable;

use ArrayObject;
use PHPUnit\Framework\TestCase;

class Foo extends TestCase
{

	/**
	 * @param ArrayObject<int, int> $countable
	 */
	public function doFoo(ArrayObject $countable): void
	{
		$this->assertEquals(5, count(...));
		$this->assertEquals(5, $countable->count(...));
	}

}
