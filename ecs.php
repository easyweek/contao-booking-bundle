<?php

declare(strict_types=1);

use Contao\EasyCodingStandard\Set\SetList;
use Symplify\EasyCodingStandard\Config\ECSConfig;

return ECSConfig::configure()
    ->withSets([SetList::CONTAO])
    ->withPaths([__DIR__.'/src', __DIR__.'/contao', __DIR__.'/tests', __DIR__.'/ecs.php'])
    ->withParallel()
    ->withCache(sys_get_temp_dir().'/ecs_easyweek_contao_booking')
;
