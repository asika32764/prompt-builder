<?php

declare(strict_types=1);

namespace Asika\PromptBuilder;

use Asika\PromptBuilder\Edge\PromptEdge;
use Windwalker\Edge\Cache\EdgeArrayCache;
use Windwalker\Edge\Cache\EdgeFileCache;
use Windwalker\Edge\Compiler\EdgeCompiler;
use Windwalker\Edge\Loader\EdgeFileLoader;
use Windwalker\Renderer\CompositeRenderer;
use Windwalker\Renderer\EdgeRenderer;
use Windwalker\Renderer\RendererInterface;

/**
 * Renders prompt templates with Windwalker Renderer. The engine is chosen by the file extension.
 *
 * With the default renderer, `{{ }}` in Edge templates escapes for prompts and `{!! !!}` prints as is. Other
 * engines keep their own escaping, use `$escaper` in those templates.
 */
class PromptRenderer
{
    protected RendererInterface $renderer;

    /** @var class-string<PromptEdge> Override this in a subclass to customize `{{ }}`. */
    protected string $edgeClass = PromptEdge::class;

    /**
     * @param string|array           $paths    Template directories, ignored if $renderer is provided.
     * @param array                  $options  Renderer options, ignored if $renderer is provided.
     * @param RendererInterface|null $renderer A custom renderer, it will not be modified.
     */
    public function __construct(string|array $paths = [], array $options = [], ?RendererInterface $renderer = null)
    {
        $this->renderer = $renderer ?? $this->createRenderer($paths, $options);
    }

    public function render(string $layout, array $data = [], array $options = []): string
    {
        return $this->renderer->render($layout, $data + ['escaper' => new PromptEscaper()], $options);
    }

    public function getRenderer(): RendererInterface
    {
        return $this->renderer;
    }

    protected function createRenderer(string|array $paths, array $options): CompositeRenderer
    {
        $renderer = new CompositeRenderer($paths, $options);

        $renderer->extend(
            function (object $adapter): object {
                if ($adapter instanceof EdgeRenderer) {
                    $adapter->setEngineBuilder(
                        fn(array $options) => new $this->edgeClass(
                            new EdgeFileLoader($options['paths'] ?? [], $options['file_extensions'] ?: null),
                            ($options['cache_path'] ?? null)
                                ? new EdgeFileCache($options['cache_path'])
                                : new EdgeArrayCache(),
                            new EdgeCompiler(),
                        ),
                    );
                }

                return $adapter;
            },
        );

        return $renderer;
    }
}
