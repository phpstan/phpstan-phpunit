<?php // lint >= 8.1

namespace ShutdownFunctionFirstClassCallable;

use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{

	public function testReference(): void
	{
		$callback = register_shutdown_function(...);
	}

}
