<?php

declare(strict_types=1);

namespace EasyWeek\ContaoBookingBundle\Booking;

use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\PageModel;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Reads the EasyWeek Booking fields of a website root and validates them.
 *
 * Nothing is replaced by a default here: an invalid value means no output and a
 * system log entry.
 */
final readonly class WidgetSettingsResolver
{
    public function __construct(
        private ContaoFramework $framework,
        #[Autowire(service: 'monolog.logger.contao.error')]
        private LoggerInterface $logger,
    ) {
    }

    public function findRootPage(PageModel $page): PageModel|null
    {
        $page->loadDetails();

        if (!$page->rootId) {
            return null;
        }

        return $this->framework->getAdapter(PageModel::class)->findById($page->rootId);
    }

    /**
     * The booking link of the website root, null while it is empty or invalid. Does
     * not log.
     */
    public function getBookingLink(PageModel $root): BookingLink|null
    {
        $url = trim((string) $root->easyweekBookingUrl);

        return '' === $url ? null : BookingLink::tryFrom($url);
    }

    /**
     * The settings for the widget on public pages, null when nothing must be output.
     */
    public function fromRootPage(PageModel $root): WidgetSettings|null
    {
        $url = trim((string) $root->easyweekBookingUrl);

        // Not configured yet: stay silent until the booking link is set.
        if ('' === $url) {
            return null;
        }

        $link = BookingLink::tryFrom($url);
        if (null === $link) {
            $this->logInvalid($root, 'easyweekBookingUrl', 'The booking link must start with https://, for example https://booking.easyweek.io/your-company.');

            return null;
        }

        $floatingButton = (bool) $root->easyweekBookingFloating;
        $buttonText = trim((string) $root->easyweekBookingText);
        if ($floatingButton && '' === $buttonText) {
            $this->logInvalid($root, 'easyweekBookingText', 'The button text is empty.');

            return null;
        }

        $position = (string) $root->easyweekBookingPosition;
        if (!\in_array($position, WidgetSettings::POSITIONS, true)) {
            $this->logInvalid($root, 'easyweekBookingPosition', 'Expected "right" or "left".');

            return null;
        }

        $background = (string) $root->easyweekBookingBackground;
        if ('' !== $background) {
            if (1 !== preg_match('/^#?([0-9a-f]{6})$/i', $background, $matches)) {
                $this->logInvalid($root, 'easyweekBookingBackground', 'Expected a hex colour such as #58B44B or an empty value.');

                return null;
            }

            $background = '#'.$matches[1];
        }

        return new WidgetSettings($link, $floatingButton, $buttonText, (bool) $root->easyweekBookingShowText, $position, $background);
    }

    private function logInvalid(PageModel $root, string $field, string $reason): void
    {
        $this->logger->error(\sprintf('EasyWeek Booking: the field "%s" of website root ID %d is invalid, nothing is output. %s', $field, $root->id, $reason));
    }
}
