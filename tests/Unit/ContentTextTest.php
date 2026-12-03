<?php

namespace Tests\Unit;

use App\MainCms\Support\ContentText;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class ContentTextTest extends TestCase
{
    #[DataProvider('editorContentProvider')]
    public function test_editor_content_remains_readable_as_plain_text(?string $html, string $expected): void
    {
        $this->assertSame($expected, ContentText::fromHtml($html));
    }

    public static function editorContentProvider(): array
    {
        return [
            'paragraphs' => ['<p>First</p><p>Second</p>', "First\nSecond"],
            'lists' => ['<ul><li>Connect</li><li>Grow</li></ul>', "- Connect\n- Grow"],
            'entities' => ['<p>Research &amp; development&nbsp;&quot;CITCOM&quot;</p>', 'Research & development "CITCOM"'],
            'unsafe markup' => ['<script>alert(1)</script><p onclick="alert(2)">Profile<br>Vision</p>', "Profile\nVision"],
            'missing field' => [null, ''],
        ];
    }
}
