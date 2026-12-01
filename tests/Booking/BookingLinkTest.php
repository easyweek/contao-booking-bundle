<?php

declare(strict_types=1);

namespace EasyWeek\ContaoBookingBundle\Tests\Booking;

use EasyWeek\ContaoBookingBundle\Booking\BookingLink;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class BookingLinkTest extends TestCase
{
    #[DataProvider('invalidLinks')]
    public function testRejectsLinksWithoutHttpsAndHost(string $value): void
    {
        $this->assertNull(BookingLink::tryFrom($value));
        $this->assertFalse(BookingLink::isValid($value));
    }

    public static function invalidLinks(): iterable
    {
        yield 'empty' => [''];
        yield 'http' => ['http://booking.easyweek.io/your-company'];
        yield 'no scheme' => ['booking.easyweek.io/your-company'];
        yield 'javascript' => ['javascript:alert(1)'];
        yield 'scheme only' => ['https://'];
    }

    public function testLoaderLivesOnTheHostOfTheLink(): void
    {
        $link = BookingLink::tryFrom(' https://booking.easyweek.io/beauty-studio-7/123/456 ');

        $this->assertNotNull($link);
        $this->assertSame('https://booking.easyweek.io/beauty-studio-7/123/456', $link->url);
        $this->assertSame('https://booking.easyweek.io/widget.js', $link->getLoaderUrl());
        $this->assertSame('https://booking.example.test:8443', BookingLink::tryFrom('https://booking.example.test:8443/a')?->getOrigin());
    }
}
