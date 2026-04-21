<?php

namespace App\Enum;

enum Environment: string
{
    case HOMOLOGACAO = 'homologacao';
    case PRODUCAO = 'producao';
}
