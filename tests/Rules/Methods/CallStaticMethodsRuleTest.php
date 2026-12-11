<?php declare(strict_types = 1);

namespace PHPStan\Rules\Methods;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use function array_merge;

/**
 * @extends RuleTestCase<CallStaticMethodsRule>
 */
class CallStaticMethodsRuleTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		/** @phpstan-ignore phpstanApi.classConstant */
		return self::getContainer()->getByType(CallStaticMethodsRule::class);
	}

	public function testArrayHasKeyTwice(): void
	{
		$this->analyse([__DIR__ . '/data/array-has-key-twice.php'], []);
	}

	/**
	 * @return string[]
	 */
	public static function getAdditionalConfigFiles(): array
	{
		return array_merge(parent::getAdditionalConfigFiles(), [
			__DIR__ . '/../../../extension.neon',
		]);
	}

}
