<?php

declare(strict_types=1);

namespace EasyWeek\ContaoBookingBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Security\Authentication\Token\TokenChecker;
use Contao\CoreBundle\Twig\FragmentTemplate;
use EasyWeek\ContaoBookingBundle\Booking\BookingLink;
use EasyWeek\ContaoBookingBundle\Booking\WidgetRenderer;
use EasyWeek\ContaoBookingBundle\Booking\WidgetSettings;
use EasyWeek\ContaoBookingBundle\Booking\WidgetSettingsResolver;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The booking form inside a page, a full booking page or a link that opens the
 * booking form.
 */
#[AsContentElement(type: self::TYPE, category: 'includes', template: 'content_element/easyweek_booking')]
final class BookingFormController extends AbstractContentElementController
{
    public const TYPE = 'easyweek_booking';
    public const TYPES = ['embed', 'page', 'button'];

    public function __construct(
        private readonly WidgetSettingsResolver $resolver,
        private readonly WidgetRenderer $renderer,
        private readonly TokenChecker $tokenChecker,
        #[Autowire(service: 'monolog.logger.contao.error')]
        private readonly LoggerInterface $logger,
    ) {
    }

    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $type = (string) $model->easyweekBookingType;
        if (!\in_array($type, self::TYPES, true)) {
            $this->logger->error(\sprintf('EasyWeek Booking: content element ID %d has the unknown type "%s", nothing is output.', $model->id, $type));

            return new Response();
        }

        $ownUrl = trim((string) $model->easyweekBookingLink);

        // The back end list has no current page to find the website root from, so it
        // shows the element's own settings.
        if ($this->isBackendScope($request)) {
            $template->set('easyweek_booking', ['notice' => false, 'type' => $type, 'url' => $ownUrl]);

            return $template->getResponse();
        }

        $page = $this->getPageModel();
        $root = null !== $page ? $this->resolver->findRootPage($page) : null;
        $rootLink = null !== $root ? $this->resolver->getBookingLink($root) : null;
        $link = '' === $ownUrl ? $rootLink : BookingLink::tryFrom($ownUrl);

        if (null === $link) {
            // Visitors see nothing; a signed-in back end user sees what to fix in the front
            // end preview.
            if (!$this->tokenChecker->hasBackendUser()) {
                return new Response();
            }

            $template->set('easyweek_booking', ['notice' => true]);

            return $template->getResponse();
        }

        $this->renderer->addLoader($link);

        $template->set('easyweek_booking', [
            'notice' => false,
            'type' => $type,
            'url' => $link->url,
            // The widget opens the booking link of the website root only, so a link of its
            // own stays a plain link.
            'link_class' => null !== $rootLink && $rootLink->url === $link->url ? WidgetSettings::TRIGGER_CLASS : WidgetSettings::LINK_CLASS,
            'width' => (int) $model->easyweekBookingWidth,
            'height' => (int) $model->easyweekBookingHeight,
            'text' => (string) $model->easyweekBookingText,
            'title' => (string) $model->easyweekBookingTitle,
        ]);

        return $template->getResponse();
    }
}
