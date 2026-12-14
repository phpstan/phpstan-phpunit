<?php // lint >= 8.1

namespace AssertSameCountFirstClassCallable;

use Closure;
use Countable;
use PHPUnit\Framework\TestCase;
use function count;

class ExampleTestCase extends TestCase
{

	public function compareCallbacks(Closure $expected, Countable $items): void
	{
		$this->assertSame($expected, count(...));
		self::assertSame($expected, $items->count(...));
	}

}
