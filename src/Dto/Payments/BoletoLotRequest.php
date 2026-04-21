<?php

namespace App\Dto\Payments;

use Symfony\Component\Validator\Constraints as Assert;

final class BoletoLotRequest extends PaymentLotRequest
{
    /** @var BoletoEntryRequest[] */
    #[Assert\Valid]
    public array $lancamentos = [];
}
