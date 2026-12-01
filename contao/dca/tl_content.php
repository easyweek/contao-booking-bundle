<?php

declare(strict_types=1);

use EasyWeek\ContaoBookingBundle\Controller\ContentElement\BookingFormController;
use EasyWeek\ContaoBookingBundle\EventListener\BookingRegexpListener;

$GLOBALS['TL_DCA']['tl_content']['palettes'][BookingFormController::TYPE] = '{type_legend},type,headline;{easyweek_booking_legend},easyweekBookingType,easyweekBookingLink;{template_legend:hide},customTpl;{protected_legend:hide},protected;{expert_legend:hide},cssID;{invisible_legend:hide},invisible,start,stop';
$GLOBALS['TL_DCA']['tl_content']['palettes']['__selector__'][] = 'easyweekBookingType';
$GLOBALS['TL_DCA']['tl_content']['subpalettes']['easyweekBookingType_embed'] = 'easyweekBookingWidth,easyweekBookingHeight,easyweekBookingTitle';
$GLOBALS['TL_DCA']['tl_content']['subpalettes']['easyweekBookingType_page'] = 'easyweekBookingTitle';
$GLOBALS['TL_DCA']['tl_content']['subpalettes']['easyweekBookingType_button'] = 'easyweekBookingText';

$GLOBALS['TL_DCA']['tl_content']['fields']['easyweekBookingType'] = [
    'inputType' => 'select',
    'options' => BookingFormController::TYPES,
    'reference' => &$GLOBALS['TL_LANG']['tl_content']['easyweekBookingType'],
    'eval' => ['submitOnChange' => true, 'tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 8, 'default' => 'embed'],
];

$GLOBALS['TL_DCA']['tl_content']['fields']['easyweekBookingLink'] = [
    'inputType' => 'text',
    'eval' => ['rgxp' => BookingRegexpListener::URL, 'decodeEntities' => true, 'maxlength' => 1024, 'placeholder' => 'https://booking.easyweek.io/your-company', 'tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 1024, 'default' => ''],
];

$GLOBALS['TL_DCA']['tl_content']['fields']['easyweekBookingWidth'] = [
    'inputType' => 'text',
    'eval' => ['mandatory' => true, 'rgxp' => 'natural', 'minval' => 1, 'maxlength' => 5, 'tl_class' => 'w25 clr'],
    'sql' => ['type' => 'integer', 'unsigned' => true, 'default' => 550],
];

$GLOBALS['TL_DCA']['tl_content']['fields']['easyweekBookingHeight'] = [
    'inputType' => 'text',
    'eval' => ['mandatory' => true, 'rgxp' => 'natural', 'minval' => 1, 'maxlength' => 5, 'tl_class' => 'w25'],
    'sql' => ['type' => 'integer', 'unsigned' => true, 'default' => 600],
];

$GLOBALS['TL_DCA']['tl_content']['fields']['easyweekBookingText'] = [
    'inputType' => 'text',
    'eval' => ['mandatory' => true, 'maxlength' => 64, 'decodeEntities' => true, 'tl_class' => 'w50 clr'],
    'sql' => ['type' => 'string', 'length' => 64, 'default' => ''],
];

$GLOBALS['TL_DCA']['tl_content']['fields']['easyweekBookingTitle'] = [
    'inputType' => 'text',
    'eval' => ['mandatory' => true, 'maxlength' => 128, 'decodeEntities' => true, 'tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 128, 'default' => ''],
];
