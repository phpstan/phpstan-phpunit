<?php // lint >= 8.6

namespace AssertSameCountPartialFunctionApplication;

use Closure;
use PHPUnit\Framework\TestCase;
use function count;

class ExampleTestCase extends TestCase
{

	public function compareCallbacks(Closure $expected): void
	{
		$this->assertSame($expected, count(?));
	}

}
