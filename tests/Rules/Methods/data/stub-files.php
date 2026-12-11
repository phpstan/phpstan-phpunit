<?php // lint >= 8.0

namespace StubFilesCallMethods;

use PHPUnit\Framework\TestCase;

interface Foo
{

}

class FooMock
{

}

class FooTest extends TestCase
{

	public function testTestDoubles(): void
	{
		$this->createPartialMock(Foo::class, ['']);
		$this->createConfiguredMock(Foo::class, [1 => 'foo']);
		$this->getMockBuilder(Foo::class)->setMockClassName(name: FooMock::class);
	}

}
