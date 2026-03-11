<?php

declare(strict_types=1);

use Maximaster\BitrixAliases\ConsoleApplication;

require_once __DIR__ . '/../src/Command.php';
require_once __DIR__ . '/../src/ConsoleApplication.php';
require_once __DIR__ . '/../src/Generator.php';
require_once __DIR__ . '/../src/HelpRequestedException.php';
require_once __DIR__ . '/../src/ModuleResolver.php';

$application = new ConsoleApplication();
exit($application->run($argv));
