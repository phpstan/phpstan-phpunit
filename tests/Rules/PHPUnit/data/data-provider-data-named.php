<?php

namespace DataProviderDataTestPhp8;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;


class NamedArgsInProvider extends TestCase
{

	/** @dataProvider aProvider */
	public function testFoo(string $expectedResult, string $input): void
	{
	}

	public function aProvider(): array
	{
		$arr = [
			[
				"input" => 'Hello World',
				"expectedResult" => " Hello World \n"
			]
		];

		if (rand(0,1)) {
			$arr = [
				[
					"input" => 123,
					"expectedResult" => " Hello World \n"
				]
			];
		}
		if (rand(0,1)) {
			$arr = [
				[
					"input" => false,
					"expectedResult" => " Hello World \n"
				]
			];
		}

		return $arr;
	}
}


class TestWrongOffsetNameArrayShapeIterable extends TestCase
{
	/** @dataProvider aProvider */
	public function testBar(int $si): void
	{
	}

	public function aProvider(): iterable
	{
		return $this->data();
	}

	/**
	 * @return iterable<array{wrong: string}>
	 */
	public function data(): iterable
	{
	}
}


class TestWrongTypeInArrayShapeIterable extends TestCase
{
	/** @dataProvider aProvider */
	public function testBar(int $si): void
	{
	}

	public function aProvider(): iterable
	{
		return $this->data();
	}

	/**
	 * @return iterable<array{si: string}>
	 */
	public function data(): iterable
	{
	}
}


class TestValidArrayShapeIterable extends TestCase
{
	/** @dataProvider aProvider */
	public function testBar(int $si): void
	{
	}

	public function aProvider(): iterable
	{
		return $this->data();
	}

	/**
	 * @return iterable<array{si: int}>
	 */
	public function data(): iterable
	{
	}
}

class TestWithData extends TestCase
{

	#[\PHPUnit\Framework\Attributes\TestWith([1])]
	#[\PHPUnit\Framework\Attributes\TestWith(['wrong'])]
	#[\PHPUnit\Framework\Attributes\TestWith(data: [false])]
	#[\PHPUnit\Framework\Attributes\TestWith(name: 'missing data')]
	public function testValue(int $value): void
	{
	}

	#[\PHPUnit\Framework\Attributes\TestWith(['valid'])]
	public function testOther(string $value): void
	{
	}

	#[\PHPUnit\Framework\Attributes\TestWith([])]
	#[\PHPUnit\Framework\Attributes\TestWith([1, 2])]
	public function testArgumentCount(int $value): void
	{
	}

	#[\PHPUnit\Framework\Attributes\TestWith([1, 'first', 'second'])]
	#[\PHPUnit\Framework\Attributes\TestWith([1, 'first', 2])]
	public function testVariadic(int $value, string ...$rest): void
	{
	}

	#[DataProvider('values')]
	#[\PHPUnit\Framework\Attributes\TestWith(['ignored'])]
	public function testWithProvider(int $value): void
	{
	}

	#[\PHPUnit\Framework\Attributes\TestWith(['ignored'])]
	#[\PHPUnit\Framework\Attributes\DataProviderExternal(self::class, 'values')]
	public function testWithExternalProvider(int $value): void
	{
	}

	public static function values(): array
	{
		return [[1]];
	}

}

class TestWithMoreData extends TestCase
{

	private const ROW = ['constant'];

	#[\PHPUnit\Framework\Attributes\TestWith(['value' => 'named'])]
	#[\PHPUnit\Framework\Attributes\TestWith(self::ROW)]
	#[\PHPUnit\Framework\Attributes\TestWith(name: 'named row', data: [1])]
	public function testMore(int $value): void
	{
	}

	#[\PHPUnit\Framework\Attributes\TestWith(['notATest'])]
	public function notATest(int $value): void
	{
	}

}

abstract class AbstractTestWithData extends TestCase
{

	#[\PHPUnit\Framework\Attributes\TestWith(['inherited'])]
	public function testInherited(int $value): void
	{
	}

}

class ConcreteTestWithData extends AbstractTestWithData
{

}
