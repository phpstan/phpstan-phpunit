<?php declare(strict_types = 1);

namespace StubFilesBefore12;

use PHPUnit\Framework\TestCase;
use function PHPStan\Testing\assertType;

interface Foo
{

}

trait FooTrait
{

}

class FooTest extends TestCase
{

	public function testTestDoubles(): void
	{
		assertType('PHPUnit\\Framework\\MockObject\\MockObject&StubFilesBefore12\\Foo', $this->getMockFromWsdl('Foo.wsdl', Foo::class));

		// a trait cannot be part of the type of the mock
		assertType('PHPUnit\\Framework\\MockObject\\MockObject', $this->getMockBuilder(FooTrait::class)->getMockForTrait());
	}

}
