<?php

namespace App\Dto\Payments;

use Symfony\Component\Validator\Constraints as Assert;

final class GruLotRequest extends PaymentLotRequest
{
    /** @var GruEntryRequest[] */
    #[Assert\Valid]
    public array $listaRequisicao = [];
}
