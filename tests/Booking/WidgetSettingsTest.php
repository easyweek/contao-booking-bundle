<?php

declare(strict_types=1);

namespace EasyWeek\ContaoBookingBundle\Tests\Booking;

use EasyWeek\ContaoBookingBundle\Booking\BookingLink;
use EasyWeek\ContaoBookingBundle\Booking\WidgetSettings;
use PHPUnit\Framework\TestCase;

final class WidgetSettingsTest extends TestCase
{
    public function testOptionsWithTheFloatingButton(): void
    {
        $settings = new WidgetSettings($this->link(), true, 'Book now', true, 'right', '');

        $this->assertSame(
            '{"url":"https://booking.easyweek.io/your-company","trigger":".easyweek-booking-button","button":{"text":"Book now","showText":true,"position":"right"}}',
            $settings->toWidgetOptionsJson(),
        );
    }

    public function testBackgroundOnlyWhenSet(): void
    {
        $settings = new WidgetSettings($this->link(), true, 'Jetzt buchen', false, 'left', '#E04F5F');

        $this->assertSame(
            ['url' => 'https://booking.easyweek.io/your-company', 'trigger' => '.easyweek-booking-button', 'button' => ['text' => 'Jetzt buchen', 'showText' => false, 'position' => 'left', 'background' => '#E04F5F']],
            $settings->toWidgetOptions(),
        );
    }

    public function testNoButtonKeyWhenTheFloatingButtonIsOff(): void
    {
        $settings = new WidgetSettings($this->link(), false, 'Book now', true, 'right', '#E04F5F');

        $this->assertSame(['url' => 'https://booking.easyweek.io/your-company', 'trigger' => '.easyweek-booking-button'], $settings->toWidgetOptions());
    }

    public function testJsonIsSafeInsideAScriptElement(): void
    {
        $settings = new WidgetSettings($this->link(), true, '</script><b>&"\'', true, 'right', '');
        $json = $settings->toWidgetOptionsJson();

        $this->assertStringNotContainsString('</script>', $json);
        $this->assertStringNotContainsString('<', $json);
        $this->assertStringNotContainsString('&', $json);
        $this->assertSame('</script><b>&"\'', json_decode($json, true)['button']['text']);
    }

    private function link(): BookingLink
    {
        $link = BookingLink::tryFrom('https://booking.easyweek.io/your-company');
        $this->assertNotNull($link);

        return $link;
    }
}
