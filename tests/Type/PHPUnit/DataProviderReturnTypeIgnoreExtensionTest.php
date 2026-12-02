<?php declare(strict_types = 1);

namespace PHPStan\Type\PHPUnit;

use PHPStan\Rules\Methods\MissingImplementedMethodReturnTypehintRule;
use PHPStan\Rules\Methods\MissingMethodReturnTypehintRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\CompositeRule;
use PHPStan\Testing\RuleTestCase;
use function array_merge;
use function class_exists;

/**
 * @extends RuleTestCase<CompositeRule>
 */
class DataProviderReturnTypeIgnoreExtensionTest extends RuleTestCase {
	protected function getRule(): Rule
	{
		/** @phpstan-ignore phpstanApi.classConstant */
		$rules = [self::getContainer()->getByType(MissingMethodReturnTypehintRule::class)];

		// newer PHPStan versions report missing return types of methods with a body in a separate rule
		// @phpstan-ignore phpstanApi.classConstant
		if (class_exists(MissingImplementedMethodReturnTypehintRule::class)) {
			/** @phpstan-ignore phpstanApi.classConstant */
			$rules[] = self::getContainer()->getByType(MissingImplementedMethodReturnTypehintRule::class);
		}

		// @phpstan-ignore argument.type
		return new CompositeRule($rules);
	}

	public function testRule(): void
	{
		$this->analyse([__DIR__ . '/data/data-provider-iterable-value.php'], [
			[
				'Method DataProviderIterableValueTest\Foo::notADataProvider() return type has no value type specified in iterable type iterable.',
				41,
				'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type'
			],
		]);
	}

	static public function getAdditionalConfigFiles(): array
	{
		return array_merge(
			parent::getAdditionalConfigFiles(),
			[
				__DIR__ . '/data/data-provider-iterable-value.neon'
			],
		);
	}
}
