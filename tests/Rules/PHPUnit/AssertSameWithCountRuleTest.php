<?php declare(strict_types = 1);

namespace PHPStan\Rules\PHPUnit;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use const PHP_VERSION_ID;

/**
 * @extends RuleTestCase<AssertSameWithCountRule>
 */
class AssertSameWithCountRuleTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return new AssertSameWithCountRule();
	}

	public function testRule(): void
	{
		$this->analyse([__DIR__ . '/data/assert-same-count.php'], [
			[
				'You should use assertCount($expectedCount, $variable) instead of assertSame($expectedCount, count($variable)).',
				10,
			],
			[
				'You should use assertCount($expectedCount, $variable) instead of assertSame($expectedCount, count($variable)).',
				22,
			],
			[
				'You should use assertCount($expectedCount, $variable) instead of assertSame($expectedCount, $variable->count()).',
				30,
			],
			[
				'You should use assertCount($expectedCount, $variable) instead of assertSame($expectedCount, count($variable)).',
				40,
			],
			[
				'You should use assertCount($expectedCount, $variable) instead of assertSame($expectedCount, count($variable)).',
				45,
			],
		]);
	}

	public function testFix(): void
	{
		$this->fix(__DIR__ . '/data/assert-same-count-fixable.php', __DIR__ . '/data/assert-same-count-fixable.php.fixed');
		// we don't expect any fixes for named arguments
		$this->fix(__DIR__ . '/data/assert-same-count-named-arguments.php', __DIR__ . '/data/assert-same-count-named-arguments.php');
	}

	public function testFirstClassCallable(): void
	{
		if (PHP_VERSION_ID < 80100) {
			self::markTestSkipped('First-class callable syntax requires PHP 8.1.');
		}

		$this->analyse([__DIR__ . '/data/assert-same-count-first-class-callable.php'], []);
	}

	public function testPartialFunctionApplication(): void
	{
		if (PHP_VERSION_ID < 80600) {
			self::markTestSkipped('Partial function application syntax requires PHP 8.6.');
		}

		$this->analyse([__DIR__ . '/data/assert-same-count-partial-function-application.php'], []);
	}

	public function testNamedArguments(): void
	{
		if (PHP_VERSION_ID < 80000) {
			self::markTestSkipped('Named arguments require PHP 8.0.');
		}

		$this->analyse([__DIR__ . '/data/assert-same-count-named-arguments.php'], [
			[
				'You should use assertCount($expectedCount, $variable) instead of assertSame($expectedCount, count($variable)).',
				12,
			],
			[
				'You should use assertCount($expectedCount, $variable) instead of assertSame($expectedCount, count($variable)).',
				13,
			],
			[
				'You should use assertCount($expectedCount, $variable) instead of assertSame($expectedCount, count($variable)).',
				15,
			],
			[
				'You should use assertCount($expectedCount, $variable) instead of assertSame($expectedCount, count($variable)).',
				17,
			],
		]);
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
