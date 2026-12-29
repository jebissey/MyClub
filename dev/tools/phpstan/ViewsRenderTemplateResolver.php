<?php

declare(strict_types=1);

namespace MyClub\Dev\PhpStan;

use Efabrica\PHPStanLatte\Collector\CollectedData\CollectedResolvedNode;
use Efabrica\PHPStanLatte\LatteContext\LatteContext;
use Efabrica\PHPStanLatte\LatteTemplateResolver\LatteTemplateResolverResult;
use Efabrica\PHPStanLatte\LatteTemplateResolver\NodeLatteTemplateResolverInterface;
use Efabrica\PHPStanLatte\Template\Template;
use Efabrica\PHPStanLatte\Template\TemplateContext;
use Efabrica\PHPStanLatte\Template\Variable;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\Variable as Variable_;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\String_;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ReflectionProvider;
use ReflectionProperty;

/**
 * Resolves templates rendered through:
 * - $this->views->render('Module/views/x.latte', $viewModel)
 * - $this->render('Module/views/x.latte', $viewModel) in subclasses of AbstractApi
 * Template variables are the public properties of the ViewModel.
 */
final class ViewsRenderTemplateResolver implements NodeLatteTemplateResolverInterface
{
    private const PARAM_TEMPLATE = 'template';
    private const PARAM_VIEW_MODEL = 'viewModel';
    private const PARAM_CONTROLLER = 'controller';
    private const API_BASE_CLASS = 'app\\apis\\AbstractApi';

    public function __construct(
        private readonly ReflectionProvider $reflectionProvider,
        private readonly string $modulesDir,
    ) {
    }

    /**
     * Runs on every parsed node: keeps only the render('literal', $viewModel) calls described above.
     *
     * @return list<CollectedResolvedNode>
     */
    public function collect(Node $node, Scope $scope): array
    {
        if (!$node instanceof MethodCall
            || !$node->name instanceof Identifier
            || $node->name->toString() !== 'render'
            || !($this->isViewsRenderer($node->var) || $this->isApiItself($node->var, $scope))
        ) {
            return [];
        }

        $args = $node->getArgs();
        if (count($args) < 2 || !$args[0]->value instanceof String_) {
            return [];
        }

        // The view model is passed directly; the legacy $viewModel->toArray() form is still accepted.
        $data = $args[1]->value;
        if ($data instanceof MethodCall
            && $data->name instanceof Identifier
            && $data->name->toString() === 'toArray'
        ) {
            $data = $data->var;
        }

        $classNames = $scope->getType($data)->getObjectClassNames();
        $classReflection = $scope->getClassReflection();
        if (count($classNames) !== 1 || $classReflection === null) {
            return [];
        }

        return [
            new CollectedResolvedNode(
                static::class,
                $scope->getFile(),
                [
                    self::PARAM_TEMPLATE => $args[0]->value->value,
                    self::PARAM_VIEW_MODEL => $classNames[0],
                    self::PARAM_CONTROLLER => $classReflection->getName(),
                ]
            ),
        ];
    }

    private function isViewsRenderer(Expr $target): bool
    {
        return $target instanceof PropertyFetch
            && $target->name instanceof Identifier
            && $target->name->toString() === 'views';
    }

    private function isApiItself(Expr $target, Scope $scope): bool
    {
        return $target instanceof Variable_
            && $target->name === 'this'
            && in_array(self::API_BASE_CLASS, $scope->getClassReflection()?->getParentClassesNames() ?? [], true);
    }

    /**
     * Runs once all nodes are collected: builds one Template per render call.
     */
    public function resolve(CollectedResolvedNode $resolvedNode, LatteContext $latteContext): LatteTemplateResolverResult
    {
        $params = $resolvedNode->getParams(); // verify the getter name in CollectedResolvedNode
        $result = new LatteTemplateResolverResult();

        $viewModelReflection = $this->reflectionProvider->getClass((string)$params[self::PARAM_VIEW_MODEL]);

        $variables = [];
        foreach ($viewModelReflection->getNativeReflection()->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
            $name = $property->getName();
            $variables[] = new Variable(
                $name,
                $viewModelReflection->getNativeProperty($name)->getReadableType()
            );
        }

        $result->addTemplate(new Template(
            $this->modulesDir . '/' . $params[self::PARAM_TEMPLATE],
            (string)$params[self::PARAM_CONTROLLER],
            'render',
            new TemplateContext($variables)
        ));

        return $result;
    }
}