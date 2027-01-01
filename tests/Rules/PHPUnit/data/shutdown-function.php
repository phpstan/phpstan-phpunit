<?php

namespace ShutdownFunctionInTest;

use PHPUnit\Framework\Attributes\RunClassInSeparateProcess;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{

	public function testRegistersCallback(): void
	{
		register_shutdown_function('getcwd');
	}

	/** @test */
	public function registersCallback(): void
	{
		\register_shutdown_function('getcwd');
	}

	public function helper(): void
	{
		register_shutdown_function('getcwd');
	}

	/** @runInSeparateProcess */
	public function testIsolatedByAnnotation(): void
	{
		register_shutdown_function('getcwd');
	}

	#[RunInSeparateProcess]
	public function testIsolatedByAttribute(): void
	{
		register_shutdown_function('getcwd');
	}

	public function testReferencesOnly(): void
	{
		$closure = static function (): void {
			register_shutdown_function('getcwd');
		};
	}

}

/** @runTestsInSeparateProcesses */
class IsolatedByAnnotationTest extends TestCase
{

	public function testCallback(): void
	{
		register_shutdown_function('getcwd');
	}

}

#[RunTestsInSeparateProcesses]
class IsolatedByAttributeTest extends TestCase
{

	public function testCallback(): void
	{
		register_shutdown_function('getcwd');
	}

}

#[RunClassInSeparateProcess]
class IsolatedClassTest extends TestCase
{

	public function testCallback(): void
	{
		register_shutdown_function('getcwd');
	}

}

/** @runClassInSeparateProcess */
class IsolatedClassByAnnotationTest extends TestCase
{

	public function testCallback(): void
	{
		register_shutdown_function('getcwd');
	}

}

class NotATest
{

	public function testCallback(): void
	{
		register_shutdown_function('getcwd');
	}

}

namespace CustomFunction;

function register_shutdown_function(string $name): void
{
}

class LocalTest extends \PHPUnit\Framework\TestCase
{

	public function testLocalFunction(): void
	{
		register_shutdown_function('getcwd');
	}

}

namespace ShutdownAlias;

use function register_shutdown_function as onShutdown;

class AliasedTest extends \PHPUnit\Framework\TestCase
{

	public function testAlias(): void
	{
		onShutdown('getcwd');
	}

	public function testOtherFunction(): void
	{
		getcwd();
	}

}

function ordinaryFunction(): void
{
	register_shutdown_function('getcwd');
}
