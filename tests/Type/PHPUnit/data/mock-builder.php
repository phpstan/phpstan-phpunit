<?php declare(strict_types = 1);

namespace MockBuilderTypes;

use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\TestCase;
use function PHPStan\Testing\assertType;

class Foo
{

}

/**
 * @extends MockBuilder<Foo>
 */
class FooMockBuilder extends MockBuilder
{

	public function getMockCount(): int
	{
		return 1;
	}

}

class FooTest extends TestCase
{

	public function testBuilder(FooMockBuilder $fooMockBuilder): void
	{
		$builder = $this->getMockBuilder(Foo::class)->disableOriginalConstructor();
		assertType('PHPUnit\\Framework\\MockObject\\MockBuilder<MockBuilderTypes\\Foo>', $builder);
		assertType('MockBuilderTypes\\Foo&PHPUnit\\Framework\\MockObject\\MockObject', $builder->getMock());

		assertType('MockBuilderTypes\\FooMockBuilder', $fooMockBuilder->disableOriginalConstructor());
		assertType('int', $fooMockBuilder->getMockCount());
	}

}
