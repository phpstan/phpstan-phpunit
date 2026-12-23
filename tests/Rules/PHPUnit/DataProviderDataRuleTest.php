<?php declare(strict_types=1);

namespace PHPStan\Rules\PHPUnit;

use PhpParser\Node;
use PHPStan\Testing\CompositeRule;
use PHPStan\Rules\Methods\CallMethodsRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPStan\Type\FileTypeMapper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use const PHP_VERSION_ID;

/**
 * @extends RuleTestCase<CompositeRule>
 */
class DataProviderDataRuleTest extends RuleTestCase
{
	private ?int $phpunitVersion;

	private ?int $phpunitMinorVersion = 0;

	protected function getRule(): Rule
	{
		$reflectionProvider = $this->createReflectionProvider();
		$phpunitVersion = new PHPUnitVersion($this->phpunitVersion, $this->phpunitMinorVersion);

		/** @var list<Rule<Node>> $rules */
		$rules = [
			new DataProviderDataRule(
				new TestMethodsHelper(
					self::getContainer()->getByType(FileTypeMapper::class),
					$phpunitVersion
				),
				new DataProviderHelper(
					$reflectionProvider,
					self::getContainer()->getByType(FileTypeMapper::class),
					self::getContainer()->getService('defaultAnalysisParser'),
					$phpunitVersion
				),
				$phpunitVersion,
			),
			self::getContainer()->getByType(CallMethodsRule::class) /** @phpstan-ignore phpstanApi.classConstant */
		];

		return new CompositeRule($rules);
	}

	public function testRule(): void
	{
		$this->phpunitVersion = 10;

		$this->analyse([__DIR__ . '/data/data-provider-data.php'], [
			[
				'Parameter #2 $input of method DataProviderDataTest\FooTest::testWithAttribute() expects string, int given.',
				24,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\FooTest::testWithAttribute() expects string, false given.',
				28,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\BarTest::testWithAnnotation() expects string, int given.',
				51,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\BarTest::testWithAnnotation() expects string, false given.',
				55,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\YieldTest::myTestMethod() expects string, int given.',
				80,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\YieldTest::myTestMethod() expects string, false given.',
				86,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\YieldFromTest::myTestMethod() expects string, int given.',
				112,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\YieldFromTest::myTestMethod() expects string, false given.',
				116,
			],
			[
				'Method DataProviderDataTest\DifferentArgumentCount::testFoo() invoked with 3 parameters, 2 required.',
				141,
			],
			[
				'Method DataProviderDataTest\DifferentArgumentCount::testFoo() invoked with 1 parameter, 2 required.',
				146,
			],
			[
				'Method DataProviderDataTest\DifferentArgumentCountWithReusedDataprovider::testFoo() invoked with 3 parameters, 2 required.',
				177,
			],
			[
				'Method DataProviderDataTest\DifferentArgumentCountWithReusedDataprovider::testFoo() invoked with 1 parameter, 2 required.',
				182,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\UnionTypeReturnTest::testFoo() expects string, int|string given.',
				216,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\YieldFromExpr::testFoo() expects string, int given.',
				236,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\YieldFromExpr::testFoo() expects string, true given.',
				238,
			],
			[
				'Parameter #1 $si of method DataProviderDataTest\TestInvalidVariadic::testBar() expects int, string given.',
				295,
			],
			[
				'Parameter #1 $s of method DataProviderDataTest\TestInvalidVariadic::testFoo() expects string, int given.',
				296,
			],
			[
				'Parameter #1 $si of method DataProviderDataTest\TestInvalidVariadic2::testBar() expects int, string given.',
				317,
			],
			[
				'Parameter #2 ...$moreS of method DataProviderDataTest\TestInvalidVariadic2::testFoo() expects int, string given.',
				317,
			],
			[
				'Parameter #4 ...$moreS of method DataProviderDataTest\TestInvalidVariadic2::testFoo() expects int, string given.',
				317,
			],
			[
				'Parameter #1 $s of method DataProviderDataTest\TestInvalidVariadic2::testFoo() expects string, int given.',
				318,
			],
			[
				'Parameter #1 $i of method DataProviderDataTest\TestArrayIterator::testBar() expects int, int|string given.',
				362,
			],
			[
				'Parameter #1 $i of method DataProviderDataTest\TestArrayIterator::testFoo() expects int, int|string given.',
				362,
			],
			[
				'Parameter #1 $s1 of method DataProviderDataTest\TestArrayIterator::testFooBar() expects string, int|string given.',
				362,
			],
			[
				'Parameter #1 $si of method DataProviderDataTest\TestWrongTypedIterable::testBar() expects int, string given.',
				380,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\AbstractBaseTest::testWithAttribute() expects string, int given.',
				407,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\AbstractBaseTest::testWithAttribute() expects string, false given.',
				411,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\ConstantArrayUnionTypeReturnTest::testFoo() expects string, int|string given.',
				446,
			],
			[
				'Method DataProviderDataTest\ConstantArrayDifferentLengthUnionTypeReturnTest::testFoo() invoked with 3 parameters, 2 required.',
				484,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\ConstantArrayDifferentLengthUnionTypeReturnTest::testFoo() expects string, int|string given.',
				484,
			],
			[
				'Parameter #2 $input of method DataProviderDataTest\ConstantArrayUnionWithDifferentValueTypeReturnTest::testFoo() expects string, int|string given.',
				517,
			],
		]);
	}


	/**
	 * @dataProvider provideNamedArgumentPHPUnitVersions
	 */
	#[DataProvider('provideNamedArgumentPHPUnitVersions')]
	public function testRulePhp8(?int $phpunitVersion): void
	{
		if (PHP_VERSION_ID < 80000) {
			self::markTestSkipped();
		}

		$this->phpunitVersion = $phpunitVersion;

		if ($phpunitVersion >= 11) {
			$errors = [
				[
					'Parameter $input of method DataProviderDataTestPhp8\NamedArgsInProvider::testFoo() expects string, int|string|false given.',
					44
				],
				[
					'Unknown parameter $wrong in call to method DataProviderDataTestPhp8\TestWrongOffsetNameArrayShapeIterable::testBar().',
					58
				],
				[
					'Missing parameter $si (int) in call to method DataProviderDataTestPhp8\TestWrongOffsetNameArrayShapeIterable::testBar().',
					58
				],
				[
					'Parameter $si of method DataProviderDataTestPhp8\TestWrongTypeInArrayShapeIterable::testBar() expects int, string given.',
					79
				],
			];
		} else {
			$errors = [
				[
					'Parameter #1 $expectedResult of method DataProviderDataTestPhp8\NamedArgsInProvider::testFoo() expects string, int|string|false given.',
					44
				],
				[
					'Parameter #1 $si of method DataProviderDataTestPhp8\TestWrongOffsetNameArrayShapeIterable::testBar() expects int, string given.',
					58
				],
				[
					'Parameter #1 $si of method DataProviderDataTestPhp8\TestWrongTypeInArrayShapeIterable::testBar() expects int, string given.',
					79
				],
			];
		}

		if ($phpunitVersion >= 10) {
			$errors[] = [
				'Parameter #1 $value of method DataProviderDataTestPhp8\TestWithData::testValue() expects int, string given.',
				115,
			];
			$errors[] = [
				'Parameter #1 $value of method DataProviderDataTestPhp8\TestWithData::testValue() expects int, false given.',
				116,
			];
			$errors[] = [
				'Method DataProviderDataTestPhp8\TestWithData::testArgumentCount() invoked with 0 parameters, 1 required.',
				127,
			];
			$errors[] = [
				'Method DataProviderDataTestPhp8\TestWithData::testArgumentCount() invoked with 2 parameters, 1 required.',
				128,
			];
			$errors[] = [
				'Parameter #3 ...$rest of method DataProviderDataTestPhp8\TestWithData::testVariadic() expects string, int given.',
				134,
			];
			$errors[] = [
				$phpunitVersion >= 11
					? 'Parameter $value of method DataProviderDataTestPhp8\TestWithMoreData::testMore() expects int, string given.'
					: 'Parameter #1 $value of method DataProviderDataTestPhp8\TestWithMoreData::testMore() expects int, string given.',
				163,
			];
			$errors[] = [
				'Parameter #1 $value of method DataProviderDataTestPhp8\TestWithMoreData::testMore() expects int, string given.',
				164,
			];
			$errors[] = [
				'Parameter #1 $value of method DataProviderDataTestPhp8\AbstractTestWithData::testInherited() expects int, string given.',
				180,
			];
		}

		$this->analyse([__DIR__ . '/data/data-provider-data-named.php'], $errors);
	}


	public function testVariadicMethod(): void
	{
		$this->phpunitVersion = 10;

		$this->analyse([__DIR__ . '/data/data-provider-variadic-method.php'], [
			[
				'Method DataProviderVariadicMethod\FooTest::testProvide2() invoked with 1 parameter, at least 2 required.',
				12,
			],
			[
				'Parameter #1 $a of method DataProviderVariadicMethod\FooTest::testProvide() expects int, string given.',
				13,
			],
			[
				'Method DataProviderVariadicMethod\FooTest::testProvide2() invoked with 1 parameter, at least 2 required.',
				13,
			],
			[
				'Parameter #1 $a of method DataProviderVariadicMethod\FooTest::testProvide2() expects int, string given.',
				13,
			],
			[
				'Parameter #2 ...$rest of method DataProviderVariadicMethod\FooTest::testProvide() expects string, int given.',
				15,
			],
			[
				'Parameter #3 ...$rest of method DataProviderVariadicMethod\FooTest::testProvide() expects string, int given.',
				15,
			],
			[
				'Parameter #2 $two of method DataProviderVariadicMethod\FooTest::testProvide2() expects string, int given.',
				15,
			],
			[
				'Parameter #3 ...$rest of method DataProviderVariadicMethod\FooTest::testProvide2() expects string, int given.',
				15,
			],
		]);
	}

	public function testTrimmingArgs(): void
	{
		$this->phpunitVersion = 10;

		$this->analyse([__DIR__ . '/data/data-provider-trimming-args.php'], [
			[
				'Method DataProviderTrimmingArgs\FooTest::testProvide() invoked with 2 parameters, 1 required.',
				12,
			],
			[
				'Method DataProviderTrimmingArgs\FooTest::testProvide2() invoked with 2 parameters, 1 required.',
				12,
			],
			[
				'Method DataProviderTrimmingArgs\FooTest::testProvide() invoked with 2 parameters, 1 required.',
				13,
			],
			[
				'Method DataProviderTrimmingArgs\FooTest::testProvide2() invoked with 2 parameters, 1 required.',
				13,
			],
			[
				'Parameter #6 ...$m of method DataProviderTrimmingArgs\BazTest::testProvide() expects int, string given.',
				90,
			],
		]);
	}

	public function testDataProviderClosure(): void
	{
		$this->phpunitVersion = 13;
		$this->phpunitMinorVersion = 4;

		$this->analyse([__DIR__ . '/data/data-provider-closure.php'], [
			[
				'Parameter #2 $b of method DataProviderClosureTest\DataTest::testAdd() expects int, string given.',
				13,
			],
			[
				'Parameter #3 $expected of method DataProviderClosureTest\DataTest::testAdd() expects int, false given.',
				15,
			],
			[
				'Parameter #3 $expected of method DataProviderClosureTest\DataTest::testNamedDataSets() expects int, string given.',
				25,
			],
			[
				'Parameter #1 $a of method DataProviderClosureTest\DataTest::testGenerator() expects int, string given.',
				34,
			],
			[
				'Parameter #2 $b of method DataProviderClosureTest\DataTest::testGenerator() expects int, true given.',
				37,
			],
			[
				'Parameter #2 $b of method DataProviderClosureTest\DataTest::testVariables() expects int, string given.',
				50,
			],
			[
				'Parameter #2 $b of method DataProviderClosureTest\DataTest::testNamedArgument() expects int, string given.',
				57,
			],
			[
				'Method DataProviderClosureTest\DataTest::testWithArgumentCountValidation() invoked with 3 parameters, 2 required.',
				71,
			],
			[
				'Parameter #1 $a of method DataProviderClosureTest\DataTest::testWithoutArgumentCountValidationTypeError() expects int, string given.',
				78,
			],
			[
				'Parameter #2 $b of method DataProviderClosureTest\DataTest::testWithoutArgumentCountValidationTypeError() expects int, string given.',
				78,
			],
			[
				'Parameter #2 $b of method DataProviderClosureTest\DataTest::testRepeated() expects int, string given.',
				99,
			],
			[
				'Parameter #2 $b of method DataProviderClosureTest\DataTest::testSingleLine() expects int, string given.',
				105,
			],
			[
				'Parameter #3 ...$rest of method DataProviderClosureTest\DataTest::testVariadicWithoutArgumentCountValidation() expects int, string given.',
				111,
			],
			[
				'Method DataProviderClosureTest\DataTest::testConstantWithArgumentCountValidation() invoked with 3 parameters, 2 required.',
				129,
			],
			[
				'Method DataProviderClosureTest\DataTest::testSameLine() invoked with 3 parameters, 2 required.',
				135,
			],
			[
				'Method DataProviderClosureTest\DataTest::testUnknownBoolArgumentCountValidation() invoked with 3 parameters, 2 required.',
				142,
			],
			[
				'Method DataProviderClosureTest\DataTest::testFalsyArgumentCountValidation() invoked with 3 parameters, 2 required.',
				150,
			],
		]);
	}

	public function testDataProviderClosureInTrait(): void
	{
		$this->phpunitVersion = 13;
		$this->phpunitMinorVersion = 4;

		// closures of test methods declared in traits are not checked,
		// and must not be mixed up with closures on the same lines in the class using the trait
		$this->analyse([
			__DIR__ . '/data/data-provider-closure-trait-user.php',
			__DIR__ . '/data/data-provider-closure-trait.php',
		], []);
	}

	/**
	 * @return iterable<array{int|null, int|null}>
	 */
	static public function provideUnsupportedDataProviderClosurePHPUnitVersions(): iterable
	{
		yield [null, null];
		yield [12, 5];
		yield [13, 3];
		yield [13, null];
	}

	/**
	 * @dataProvider provideUnsupportedDataProviderClosurePHPUnitVersions
	 */
	#[DataProvider('provideUnsupportedDataProviderClosurePHPUnitVersions')]
	public function testDataProviderClosureUnsupportedPHPUnitVersion(?int $major, ?int $minor): void
	{
		$this->phpunitVersion = $major;
		$this->phpunitMinorVersion = $minor;

		$errors = [];
		// TestWith rows are only used when the PHPUnit version is known to lack #[DataProviderClosure]
		if ($major >= 10 && $minor !== null) {
			$errors[] = [
				'Parameter #1 $value of method DataProviderClosureTest\DataTest::testWithClosure() expects int, string given.',
				166,
			];
		}

		$this->analyse([__DIR__ . '/data/data-provider-closure.php'], $errors);
	}

	static public function provideNamedArgumentPHPUnitVersions(): iterable
	{
		yield [null]; // unknown phpunit version
		yield [9]; // PHPUnit 9.x does not support attributes

		if (PHP_VERSION_ID >= 80100) {
			yield [10]; // PHPUnit 10.x requires PHP 8.1+
		}
		if (PHP_VERSION_ID >= 80200) {
			yield [11]; // PHPUnit 11.x requires PHP 8.2+
		}
	}

	/**
	 * @dataProvider provideNamedArgumentPHPUnitVersions
	 */
	#[DataProvider('provideNamedArgumentPHPUnitVersions')]
	public function testNamedArgumentsInDataProviders(?int $phpunitVersion): void
	{
		$this->phpunitVersion = $phpunitVersion;

		if ($phpunitVersion >= 11) {
			$errors = [];
		} else {
			$errors = [
				[
					'Parameter #1 $int of method DataProviderNamedArgs\FooTest::testFoo() expects int, string given.',
					26
				],
				[
					'Parameter #2 $string of method DataProviderNamedArgs\FooTest::testFoo() expects string, int given.',
					26
				],
			];
		}

		$this->analyse([__DIR__ . '/data/data-provider-named-args.php'], $errors);
	}

	/**
	 * @return string[]
	 */
	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/../../../extension.neon',
		];
	}
}
