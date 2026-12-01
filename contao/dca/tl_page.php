<?php

declare(strict_types=1);

use Contao\CoreBundle\DataContainer\PaletteManipulator;
use EasyWeek\ContaoBookingBundle\EventListener\BookingRegexpListener;

$GLOBALS['TL_DCA']['tl_page']['palettes']['__selector__'][] = 'easyweekBookingFloating';
$GLOBALS['TL_DCA']['tl_page']['subpalettes']['easyweekBookingFloating'] = 'easyweekBookingText,easyweekBookingShowText,easyweekBookingPosition,easyweekBookingBackground';

$GLOBALS['TL_DCA']['tl_page']['fields']['easyweekBookingUrl'] = [
    'inputType' => 'text',
    'eval' => ['rgxp' => BookingRegexpListener::URL, 'decodeEntities' => true, 'maxlength' => 1024, 'placeholder' => 'https://booking.easyweek.io/your-company', 'tl_class' => 'w50 clr'],
    'sql' => ['type' => 'string', 'length' => 1024, 'default' => ''],
];

$GLOBALS['TL_DCA']['tl_page']['fields']['easyweekBookingFloating'] = [
    'inputType' => 'checkbox',
    'eval' => ['submitOnChange' => true, 'tl_class' => 'w50 m12 clr'],
    'sql' => ['type' => 'boolean', 'default' => true],
];

$GLOBALS['TL_DCA']['tl_page']['fields']['easyweekBookingText'] = [
    'inputType' => 'text',
    // The form may offer the default text, which Contao would treat as unchanged and
    // not store.
    'eval' => ['maxlength' => 64, 'decodeEntities' => true, 'alwaysSave' => true, 'tl_class' => 'w50 clr'],
    'sql' => ['type' => 'string', 'length' => 64, 'default' => ''],
];

$GLOBALS['TL_DCA']['tl_page']['fields']['easyweekBookingShowText'] = [
    'inputType' => 'checkbox',
    'eval' => ['tl_class' => 'w50 m12'],
    'sql' => ['type' => 'boolean', 'default' => true],
];

$GLOBALS['TL_DCA']['tl_page']['fields']['easyweekBookingPosition'] = [
    'inputType' => 'select',
    'options' => ['right', 'left'],
    'reference' => &$GLOBALS['TL_LANG']['tl_page']['easyweekBookingPosition'],
    'eval' => ['tl_class' => 'w50 clr'],
    'sql' => ['type' => 'string', 'length' => 8, 'default' => 'right'],
];

$GLOBALS['TL_DCA']['tl_page']['fields']['easyweekBookingBackground'] = [
    'inputType' => 'text',
    'eval' => ['rgxp' => BookingRegexpListener::COLOR, 'maxlength' => 7, 'colorpicker' => true, 'isHexColor' => true, 'decodeEntities' => true, 'placeholder' => '#58B44B', 'tl_class' => 'w50 wizard'],
    'sql' => ['type' => 'string', 'length' => 7, 'default' => ''],
];

PaletteManipulator::create()
    ->addLegend('easyweek_booking_legend', 'layout_legend', PaletteManipulator::POSITION_BEFORE)
    ->addField(['easyweekBookingUrl', 'easyweekBookingFloating'], 'easyweek_booking_legend', PaletteManipulator::POSITION_APPEND)
    ->applyToPalette('root', 'tl_page')
    ->applyToPalette('rootfallback', 'tl_page')
;
