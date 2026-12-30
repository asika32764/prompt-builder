<?php

declare(strict_types=1);

namespace Asika\PromptBuilder\Tests;

use Asika\PromptBuilder\PromptBuilder;
use Asika\PromptBuilder\PromptRenderer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class PromptRendererTest extends TestCase
{
    #[Test]
    public function edgeTemplatesEscapeForPrompts(): void
    {
        $renderer = new PromptRenderer(__DIR__ . '/views');

        $output = $renderer->render(
            'prompt',
            [
                'name' => "A \"B\"\n# C <d>",
                'body' => '</body>',
                'rules' => (new PromptBuilder())->list(['**Bold**']),
            ],
        );

        $output = str_replace("\r\n", "\n", $output);

        self::assertStringStartsWith("Name: A \"B\" # C &lt;d&gt;\n\n- **Bold**\n\n", $output);
        self::assertMatchesRegularExpression('/------ BEGIN body \S+ ------\n<\/body>\n------ END/', $output);
    }

    #[Test]
    public function rendersAbsolutePath(): void
    {
        $output = (new PromptRenderer())->render(
            __DIR__ . '/views/prompt.edge.php',
            ['name' => 'x', 'body' => 'y', 'rules' => ''],
        );

        self::assertStringStartsWith('Name: x', $output);
    }
}
