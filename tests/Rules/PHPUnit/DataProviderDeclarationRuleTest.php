<?php declare(strict_types=1);

namespace PHPStan\Rules\PHPUnit;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPStan\Type\FileTypeMapper;
use PHPUnit\Framework\Attributes\DataProvider;


/**
 * @extends RuleTestCase<DataProviderDeclarationRule>
 */
class DataProviderDeclarationRuleTest extends RuleTestCase
{
	private ?int $phpunitVersion;

	protected function getRule(): Rule
	{
		$reflection = $this->createReflectionProvider();

		return new DataProviderDeclarationRule(
			new DataProviderHelper(
				$reflection,
				self::getContainer()->getByType(FileTypeMapper::class),
				self::getContainer()->getService('defaultAnalysisParser'),
				new PHPUnitVersion($this->phpunitVersion, 0)
			),
			true,
			true
		);
	}

	/**
	 * @dataProvider provideVersions
	 */
	#[DataProvider('provideVersions')]
	public function testRule(?int $version): void
	{
		$this->phpunitVersion = $version;

		if ($version >= 10) {
			$errors = [
				[
					'@dataProvider providebaz related method is used with incorrect case: provideBaz.',
					16,
				],
				[
					'@dataProvider provideQux related method must be static in PHPUnit 10 and newer.',
					16,
				],
				[
					'@dataProvider provideQuux related method must be public.',
					16,
				],
				[
					'@dataProvider provideNonExisting related method not found.',
					70,
				],
				[
					'@dataProvider NonExisting::provideNonExisting related class not found.',
					70,
				],
				[
					'@dataProvider provideNonExisting related method not found.',
					85,
				],
				[
					'@dataProvider provideNonExisting2 related method not found.',
					86,
				],
				[
					'@dataProvider ExampleTestCase\\BarTestCase::providetootherclass related method is used with incorrect case: provideToOtherClass.',
					87,
				],
				[
					'@dataProvider ExampleTestCase\\BarTestCase::providetootherclass related method is used with incorrect case: provideToOtherClass.',
					88,
				],
			];
		} else {
			$errors = [
				[
					'@dataProvider providebaz related method is used with incorrect case: provideBaz.',
					16,
				],
				[
					'@dataProvider provideQuux related method must be public.',
					16,
				],
				[
					'@dataProvider provideNonExisting related method not found.',
					70,
				],
				[
					'@dataProvider NonExisting::provideNonExisting related class not found.',
					70,
				],
			];
		}

		$this->analyse([__DIR__ . '/data/data-provider-declaration.php'], $errors);
	}

	static public function provideVersions(): iterable
	{
		return [
			[null],
			[9],
			[10]
		];
	}

	public function testNumericDataProviderName(): void
	{
		$this->phpunitVersion = 10;

		$this->analyse([__DIR__ . '/data/data-provider-numeric-name.php'], [
			[
				'@dataProvider 123 related method not found.',
				10,
			],
			[
				'@dataProvider 01 related method not found.',
				15,
			],
			[
				'@dataProvider 456 related method not found.',
				23,
			],
			[
				'@dataProvider 0 related method not found.',
				27,
			],
			[
				'@dataProvider -1 related method not found.',
				32,
			],
			[
				'@dataProvider 9223372036854775808 related method not found.',
				37,
			],
			[
				'@dataProvider -9223372036854775809 related method not found.',
				42,
			],
		]);
	}

	public function testFixDataProviderStatic(): void
	{
		$this->phpunitVersion = 10;

		$this->fix(__DIR__ . '/data/data-provider-static-fix.php', __DIR__ . '/data/data-provider-static-fix.php.fixed');
	}

	public function testFixDataProviderStaticWithSameNamedMethodInOtherClass(): void
	{
		$this->phpunitVersion = 10;

		$this->fix(__DIR__ . '/data/data-provider-static-fix-same-name.php', __DIR__ . '/data/data-provider-static-fix-same-name.php.fixed');
	}

	public function testFixDataProviderStaticDoesNotChangeMethodAtSamePositionInTestFile(): void
	{
		$this->phpunitVersion = 10;

		$this->fix(__DIR__ . '/data/data-provider-static-fix-parent.php', __DIR__ . '/data/data-provider-static-fix-parent.php.fixed');
	}

	public function testFixDataProviderStaticDeclaredInParentClassFile(): void
	{
		$this->phpunitVersion = 10;

		$this->fixOtherFile(
			__DIR__ . '/data/data-provider-static-fix-parent.php',
			__DIR__ . '/data/data-provider-static-fix-parent-base.php',
			__DIR__ . '/data/data-provider-static-fix-parent-base.php.fixed',
		);
	}

	public function testFixDataProviderStaticDeclaredInTraitInSameFile(): void
	{
		$this->phpunitVersion = 10;

		$this->fix(__DIR__ . '/data/data-provider-static-fix-trait.php', __DIR__ . '/data/data-provider-static-fix-trait.php.fixed');
	}

	public function testFixDataProviderStaticDeclaredInTraitInOtherFile(): void
	{
		$this->phpunitVersion = 10;

		$this->fixOtherFile(
			__DIR__ . '/data/data-provider-static-fix-trait-other-file.php',
			__DIR__ . '/data/data-provider-static-fix-trait-other-file-trait.php',
			__DIR__ . '/data/data-provider-static-fix-trait-other-file-trait.php.fixed',
		);
	}

	public function testFixDataProviderPublic(): void
	{
		$this->phpunitVersion = 10;

		$this->fix(__DIR__ . '/data/data-provider-public-fix.php', __DIR__ . '/data/data-provider-public-fix.php.fixed');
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
