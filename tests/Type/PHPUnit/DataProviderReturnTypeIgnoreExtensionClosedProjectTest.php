<?php declare(strict_types = 1);

namespace PHPStan\Type\PHPUnit;

use PHPStan\Rules\MissingReturnTypeFixRule;
use PHPStan\Rules\Methods\MissingImplementedMethodReturnTypehintRule;
use PHPStan\Rules\PHPUnit\DataProviderMethodCollector;
use PHPStan\Rules\Rule;
use PHPStan\Testing\CompositeRule;
use PHPStan\Testing\RuleTestCase;
use function array_merge;
use function class_exists;

/**
 * In a closed project, the missing return types of methods that can be overridden
 * are reported by a rule on CollectedDataNode, without the scope of the method.
 *
 * @extends RuleTestCase<CompositeRule>
 */
class DataProviderReturnTypeIgnoreExtensionClosedProjectTest extends RuleTestCase
{

	protected function setUp(): void
	{
		// @phpstan-ignore phpstanApi.classConstant
		if (!class_exists(MissingReturnTypeFixRule::class)) {
			self::markTestSkipped('Requires PHPStan with the projectType parameter.');
		}

		parent::setUp();
	}

	protected function getRule(): Rule
	{
		// @phpstan-ignore argument.type
		return new CompositeRule([
			/** @phpstan-ignore phpstanApi.classConstant */
			self::getContainer()->getByType(MissingImplementedMethodReturnTypehintRule::class),
			/** @phpstan-ignore phpstanApi.classConstant */
			self::getContainer()->getByType(MissingReturnTypeFixRule::class),
		]);
	}

	protected function getCollectors(): array
	{
		return [
			self::getContainer()->getByType(DataProviderMethodCollector::class),
		];
	}

	public function testRule(): void
	{
		$this->analyse([__DIR__ . '/data/data-provider-iterable-value.php'], [
			[
				'Method DataProviderIterableValueTest\Foo::notADataProvider() return type has no value type specified in iterable type iterable.',
				41,
				'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
			],
		]);
	}

	public function testDataProviderInTrait(): void
	{
		$this->analyse([__DIR__ . '/data/data-provider-iterable-value-trait.php'], [
			[
				'Method DataProviderIterableValueTraitTest\Foo::notATraitDataProvider() return type has no value type specified in iterable type iterable.',
				14,
				'See: https://phpstan.org/blog/solving-phpstan-no-value-type-specified-in-iterable-type',
			],
		]);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return array_merge(
			parent::getAdditionalConfigFiles(),
			[
				__DIR__ . '/data/data-provider-iterable-value-closed-project.neon',
			],
		);
	}

}
