<?php

declare(strict_types=1);

namespace EasyWeek\ContaoBookingBundle\Booking;

/**
 * Validated settings of the floating button of one website root.
 */
final readonly class WidgetSettings
{
    public const TRIGGER_CLASS = 'easyweek-booking-button';
    public const LINK_CLASS = 'easyweek-booking-link';
    public const POSITIONS = ['right', 'left'];

    public function __construct(
        public BookingLink $link,
        public bool $floatingButton,
        public string $buttonText,
        public bool $showText,
        public string $position,
        public string $buttonBackground,
    ) {
    }

    /**
     * The options object of `new EasyWeekWidget()`, keys in the order url, trigger, button.
     *
     * @return array<string, mixed>
     */
    public function toWidgetOptions(): array
    {
        $options = [
            'url' => $this->link->url,
            'trigger' => '.'.self::TRIGGER_CLASS,
        ];

        if (!$this->floatingButton) {
            return $options;
        }

        $options['button'] = [
            'text' => $this->buttonText,
            'showText' => $this->showText,
            'position' => $this->position,
        ];

        if ('' !== $this->buttonBackground) {
            $options['button']['background'] = $this->buttonBackground;
        }

        return $options;
    }

    /**
     * JSON that is safe inside a script element.
     */
    public function toWidgetOptionsJson(): string
    {
        return json_encode($this->toWidgetOptions(), JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES);
    }
}
