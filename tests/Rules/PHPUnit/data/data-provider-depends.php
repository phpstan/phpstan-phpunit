<?php

namespace DataProviderDepends;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\Attributes\DependsExternal;
use PHPUnit\Framework\Attributes\DependsOnClass;
use PHPUnit\Framework\TestCase;

class FooTest extends TestCase
{

	public static function provideValues(): iterable
	{
		yield [1];
		yield [];
		yield ['bad'];
	}

	public function testValue(): string
	{
		return 'value';
	}

	#[DependsOnClass(BarTest::class)]
	#[Depends('testValue')]
	#[DataProvider('provideValues')]
	public function testWithDependency(int $number, string $value): void
	{
	}

	#[Depends('testValue')]
	#[DependsExternal(BarTest::class, 'testFlag')]
	#[DataProvider('provideValues')]
	public function testWithDependencies(int $number, string $value, bool $flag): void
	{
	}

}

class BarTest extends TestCase
{

	public function testFlag(): bool
	{
		return true;
	}

	public static function provideNumber(): iterable
	{
		yield [1];
	}

	/** @dataProvider provideNumber */
	#[Depends('testFlag')]
	public function testWithFlag(int $number, bool $flag): void
	{
	}

}
