<?php

declare(strict_types=1);

namespace EasyWeek\ContaoBookingBundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use EasyWeek\ContaoBookingBundle\EasyWeekBookingBundle;

final class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(EasyWeekBookingBundle::class)->setLoadAfter([ContaoCoreBundle::class]),
        ];
    }
}
