<?php

declare(strict_types=1);

namespace EasyWeek\ContaoBookingBundle\EventListener;

use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Contao\CoreBundle\Event\LayoutEvent;
use Contao\LayoutModel;
use Contao\PageModel;
use Contao\PageRegular;
use EasyWeek\ContaoBookingBundle\Booking\WidgetRenderer;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/**
 * Adds the widget to every front end page: the hook serves legacy page layouts,
 * the event serves Twig layouts.
 */
final readonly class AddBookingWidgetListener
{
    public function __construct(private WidgetRenderer $renderer)
    {
    }

    #[AsHook('generatePage')]
    public function onGeneratePage(PageModel $page, LayoutModel $layout, PageRegular $pageRegular): void
    {
        $this->renderer->addWidgetToPage($page);
    }

    #[AsEventListener]
    public function onLayout(LayoutEvent $event): void
    {
        $this->renderer->addWidgetToPage($event->getPage());
    }
}
