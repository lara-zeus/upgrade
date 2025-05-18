<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\Name\RenameClassRector;
use Rector\Set\ValueObject\SetList;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig
        ->ruleWithConfiguration(
            RenameClassRector::class,
            [
                'LaraZeus\\Sky\\Models\\PostStatus' => 'LaraZeus\\Sky\\Enums\\PostStatus',
                'LaraZeus\\Bolt\\Models\\FormsStatus' => 'LaraZeus\Bolt\Enums\FormsStatus',
                'LaraZeus\\Thunder\\Models\\TicketsStatus' => 'LaraZeus\Thunder\Enums\TicketsStatus',
                'LaraZeus\\Pontus\\Models\\Features' => 'LaraZeus\Pontus\Enums\Features',
                'LaraZeus\\Pontus\\Models\\Intervals' => 'LaraZeus\Pontus\Enums\Intervals',
                'LaraZeus\\Pontus\\Models\\RequestStatus' => 'LaraZeus\Pontus\Enums\RequestStatus',
            ],
        );
};

