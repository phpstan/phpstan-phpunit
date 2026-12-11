<?php declare(strict_types = 1);

namespace StubFiles;

use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\TestCase;
use function PHPStan\Testing\assertType;

interface Foo
{

}

abstract class AbstractFoo
{

	abstract public function doFoo(): void;

}

class FooTest extends TestCase
{

	public function testTestDoubles(): void
	{
		assertType('PHPUnit\\Framework\\MockObject\\Stub&StubFiles\\Foo', $this->createStub(Foo::class));
		assertType('PHPUnit\\Framework\\MockObject\\MockObject&StubFiles\\Foo', $this->createMock(Foo::class));
		assertType('PHPUnit\\Framework\\MockObject\\MockObject&StubFiles\\Foo', $this->createConfiguredMock(Foo::class, []));
		assertType('PHPUnit\\Framework\\MockObject\\MockObject&StubFiles\\AbstractFoo', $this->createPartialMock(AbstractFoo::class, ['doFoo']));
		assertType('PHPUnit\\Framework\\MockObject\\MockBuilder<StubFiles\\Foo>', $this->getMockBuilder(Foo::class));
		assertType('PHPUnit\\Framework\\MockObject\\MockObject&StubFiles\\Foo', $this->getMockBuilder(Foo::class)->getMock());
		assertType('PHPUnit\\Framework\\MockObject\\MockBuilder<StubFiles\\Foo>', new MockBuilder($this, Foo::class));
	}

}
