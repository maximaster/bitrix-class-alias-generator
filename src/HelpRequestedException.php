<?php

declare(strict_types=1);

namespace Maximaster\BitrixAliases;

use RuntimeException;

final class HelpRequestedException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Help requested');
    }
}
