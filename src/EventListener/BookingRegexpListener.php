<?php

declare(strict_types=1);

namespace EasyWeek\ContaoBookingBundle\EventListener;

use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Contao\Widget;
use EasyWeek\ContaoBookingBundle\Booking\BookingLink;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Field checks of the back end forms, shown at the field by Contao.
 */
#[AsHook('addCustomRegexp')]
final readonly class BookingRegexpListener
{
    public const URL = 'easyweek_booking_url';
    public const COLOR = 'easyweek_booking_color';

    public function __construct(private TranslatorInterface $translator)
    {
    }

    public function __invoke(string $regexp, mixed $input, Widget $widget): bool
    {
        if (self::URL === $regexp) {
            if (!BookingLink::isValid((string) $input)) {
                $widget->addError($this->translator->trans('ERR.easyweekBookingUrl', [], 'contao_default'));
            }

            return true;
        }

        if (self::COLOR === $regexp) {
            if (1 !== preg_match('/^#?[0-9a-f]{6}$/i', trim((string) $input))) {
                $widget->addError($this->translator->trans('ERR.easyweekBookingColor', [], 'contao_default'));
            }

            return true;
        }

        return false;
    }
}
