<?php

declare(strict_types=1);

namespace EasyWeek\ContaoBookingBundle\Booking;

/**
 * An https booking link such as https://booking.easyweek.io/your-company.
 */
final readonly class BookingLink
{
    private function __construct(
        public string $url,
        private string $origin,
    ) {
    }

    public static function tryFrom(string $value): self|null
    {
        $value = trim($value);
        $parts = parse_url($value);

        if (!\is_array($parts) || !isset($parts['scheme'], $parts['host']) || 'https' !== strtolower($parts['scheme']) || '' === $parts['host']) {
            return null;
        }

        $origin = 'https://'.$parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '');

        return new self($value, $origin);
    }

    public static function isValid(string $value): bool
    {
        return null !== self::tryFrom($value);
    }

    /**
     * The loader lives on the host of the booking link.
     */
    public function getLoaderUrl(): string
    {
        return $this->origin.'/widget.js';
    }

    public function getOrigin(): string
    {
        return $this->origin;
    }
}
