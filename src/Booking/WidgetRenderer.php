<?php

declare(strict_types=1);

namespace EasyWeek\ContaoBookingBundle\Booking;

use Contao\CoreBundle\Routing\ResponseContext\Csp\CspHandler;
use Contao\CoreBundle\Routing\ResponseContext\ResponseContextAccessor;
use Contao\PageModel;

/**
 * Adds the widget loader and its init call to the end of the page body, once per page.
 */
final readonly class WidgetRenderer
{
    public const LOADER_KEY = 'easyweek_booking_loader';
    public const INIT_KEY = 'easyweek_booking_init';

    public function __construct(
        private WidgetSettingsResolver $resolver,
        private ResponseContextAccessor $responseContextAccessor,
    ) {
    }

    public function addWidgetToPage(PageModel $page): void
    {
        // Legacy and Twig layouts can both reach this for the same request.
        if (isset($GLOBALS['TL_BODY'][self::INIT_KEY])) {
            return;
        }

        $root = $this->resolver->findRootPage($page);
        if (null === $root) {
            return;
        }

        $settings = $this->resolver->fromRootPage($root);
        if (null === $settings) {
            return;
        }

        $this->addLoader($settings->link);

        $nonce = $this->getCsp()?->getNonce('script-src');

        $GLOBALS['TL_BODY'][self::INIT_KEY] = \sprintf(
            '<script%s>window.easyweekBooking = new EasyWeekWidget(%s);</script>',
            $nonce ? ' nonce="'.htmlspecialchars($nonce, ENT_QUOTES).'"' : '',
            $settings->toWidgetOptionsJson(),
        );
    }

    /**
     * The booking form needs the loader on its page too, also when the floating
     * button is off.
     */
    public function addLoader(BookingLink $link): void
    {
        $csp = $this->getCsp();
        $csp?->addSource('script-src', $link->getOrigin());
        $csp?->addSource('frame-src', $link->getOrigin());

        if (isset($GLOBALS['TL_BODY'][self::LOADER_KEY])) {
            return;
        }

        $GLOBALS['TL_BODY'][self::LOADER_KEY] = \sprintf('<script src="%s"></script>', htmlspecialchars($link->getLoaderUrl(), ENT_QUOTES));
    }

    private function getCsp(): CspHandler|null
    {
        $responseContext = $this->responseContextAccessor->getResponseContext();

        return $responseContext?->has(CspHandler::class) ? $responseContext->get(CspHandler::class) : null;
    }
}
