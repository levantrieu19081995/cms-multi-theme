<?php

declare(strict_types=1);

namespace Tests\Unit;

use Modules\CmsFrontend\Support\MapEmbed;
use PHPUnit\Framework\TestCase;

final class MapEmbedTest extends TestCase
{
    private const EMBED = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3933.8!2d105.95!3d9.61!5e0!3m2!1svi!2s';

    public function test_embed_link_is_used_as_is(): void
    {
        $this->assertSame(self::EMBED, MapEmbed::src(self::EMBED));
        $this->assertSame(self::EMBED, MapEmbed::src('  '.self::EMBED.'  '));
    }

    public function test_iframe_code_pasted_from_google_maps_gives_its_src(): void
    {
        $code = '<iframe src="'.self::EMBED.'" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>';
        $this->assertSame(self::EMBED, MapEmbed::src($code));
        $this->assertSame(self::EMBED, MapEmbed::src(htmlspecialchars($code)));
    }

    public function test_place_link_with_coordinates_or_query_becomes_an_embed_link(): void
    {
        $this->assertSame('https://maps.google.com/maps?q=10.98%2C106.65&z=16&output=embed',
            MapEmbed::src('https://www.google.com/maps/place/SBUT/@10.98,106.65,17z/data=!3m1'));
        $this->assertSame('https://maps.google.com/maps?q=Thu+Dau+Mot&z=16&output=embed', MapEmbed::src('https://www.google.com/maps?q=Thu+Dau+Mot'));
    }

    public function test_anything_that_is_not_a_google_maps_https_address_is_refused(): void
    {
        foreach ([null, '', 'http://www.google.com/maps/embed?pb=x', 'https://evil.example/maps/embed?pb=x', 'https://www.google.com/search?q=x',
            'https://maps.app.goo.gl/abc', 'javascript:alert(1)', '<iframe src="https://evil.example/x"></iframe>', '<iframe></iframe>'] as $value) {
            $this->assertNull(MapEmbed::src($value), (string) $value);
        }
    }
}
