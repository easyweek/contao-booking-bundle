<?php

declare(strict_types=1);

namespace EasyWeek\ContaoBookingBundle\EventListener\DataContainer;

use Contao\CoreBundle\DependencyInjection\Attribute\AsCallback;
use Contao\DataContainer;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Translated defaults of the visible texts and the check that the button text is
 * not empty.
 */
final readonly class BookingDefaultsListener
{
    public function __construct(private TranslatorInterface $translator)
    {
    }

    #[AsCallback(table: 'tl_page', target: 'config.onload')]
    public function setPageDefaults(): void
    {
        $GLOBALS['TL_DCA']['tl_page']['fields']['easyweekBookingText']['default'] = $this->translator->trans('tl_page.easyweekBookingTextDefault', [], 'contao_tl_page');
    }

    #[AsCallback(table: 'tl_content', target: 'config.onload')]
    public function setContentDefaults(): void
    {
        $GLOBALS['TL_DCA']['tl_content']['fields']['easyweekBookingText']['default'] = $this->translator->trans('tl_content.easyweekBookingTextDefault', [], 'contao_tl_content');
        $GLOBALS['TL_DCA']['tl_content']['fields']['easyweekBookingTitle']['default'] = $this->translator->trans('tl_content.easyweekBookingTitleDefault', [], 'contao_tl_content');
    }

    /**
     * A website root created before the bundle was installed has no button text yet:
     * offer the default in the form.
     */
    #[AsCallback(table: 'tl_page', target: 'fields.easyweekBookingText.load')]
    public function prefillButtonText(mixed $value, DataContainer $dc): mixed
    {
        $record = $dc->getCurrentRecord();

        if ('' === (string) $value && null !== $record && '' === (string) $record['easyweekBookingUrl']) {
            return $this->translator->trans('tl_page.easyweekBookingTextDefault', [], 'contao_tl_page');
        }

        return $value;
    }

    // Screen readers read the text even when the icon shows alone, so it cannot be empty.
    #[AsCallback(table: 'tl_page', target: 'fields.easyweekBookingText.save')]
    public function checkButtonText(mixed $value): mixed
    {
        if ('' === trim((string) $value)) {
            throw new \InvalidArgumentException($this->translator->trans('ERR.easyweekBookingText', [], 'contao_default'));
        }

        return trim((string) $value);
    }
}
