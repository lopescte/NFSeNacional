<?php

declare(strict_types=1);

namespace Lopescte\NfseNacional\Config;

enum Environment: string
{
    case RESTRICTED_PRODUCTION = 'producao_restrita';
    case PRODUCTION = 'producao';
}

