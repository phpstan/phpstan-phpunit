<?php declare(strict_types = 1);

namespace StubFilesAssertIsList;

use PHPUnit\Framework\Assert;
use function PHPStan\Testing\assertType;

class Foo
{

	/**
	 * @param array<mixed> $a
	 */
	public function doFoo(array $a): void
	{
		Assert::assertIsList($a);
		assertType('list<mixed>', $a);
	}

}
