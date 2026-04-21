<?php

namespace App\Dto\Payments;

use Symfony\Component\Validator\Constraints as Assert;

final class DarfLotRequest extends PaymentLotRequest
{
    /** @var DarfEntryRequest[] */
    #[Assert\Valid]
    public array $lancamentos = [];
}
