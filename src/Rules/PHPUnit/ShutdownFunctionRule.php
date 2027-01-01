<?php declare(strict_types = 1);

namespace PHPStan\Rules\PHPUnit;

use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use function preg_match;
use function strtolower;

/**
 * @implements Rule<FuncCall>
 */
final class ShutdownFunctionRule implements Rule
{

	private TestMethodsHelper $testMethodsHelper;

	private ReflectionProvider $reflectionProvider;

	public function __construct(TestMethodsHelper $testMethodsHelper, ReflectionProvider $reflectionProvider)
	{
		$this->testMethodsHelper = $testMethodsHelper;
		$this->reflectionProvider = $reflectionProvider;
	}

	public function getNodeType(): string
	{
		return FuncCall::class;
	}

	public function processNode(Node $node, Scope $scope): array
	{
		if (!$node->name instanceof Node\Name || $node->isPartialFunctionApplication() || $scope->isInAnonymousFunction()) {
			return [];
		}

		$class = $scope->getClassReflection();
		$method = $scope->getFunction();
		if ($class === null || !$method instanceof MethodReflection) {
			return [];
		}

		$name = $this->reflectionProvider->resolveFunctionName($node->name, $scope);
		if ($name === null || strtolower($name) !== 'register_shutdown_function') {
			return [];
		}

		$test = $this->testMethodsHelper->getTestMethodReflection($class, $method, $scope);
		if ($test === null) {
			return [];
		}

		$reflection = $class->getNativeReflection()->getBetterReflection();
		if (
			$test->getAttributesByName('PHPUnit\Framework\Attributes\RunInSeparateProcess') !== []
			|| $reflection->getAttributesByName('PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses') !== []
			|| $reflection->getAttributesByName('PHPUnit\Framework\Attributes\RunClassInSeparateProcess') !== []
			|| preg_match('~@runInSeparateProcess\b~', $test->getDocComment() ?? '') === 1
			|| preg_match('~@run(TestsInSeparateProcesses|ClassInSeparateProcess)\b~', $reflection->getDocComment() ?? '') === 1
		) {
			return [];
		}

		return [
			RuleErrorBuilder::message('Calling register_shutdown_function() in a non-isolated test leaves a callback registered until process shutdown.')
				->identifier('phpunit.shutdownFunction')
				->build(),
		];
	}

}
