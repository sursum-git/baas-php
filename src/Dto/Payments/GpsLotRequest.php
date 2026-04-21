<?php

namespace App\Dto\Payments;

use Symfony\Component\Validator\Constraints as Assert;

final class GpsLotRequest extends PaymentLotRequest
{
    /** @var GpsEntryRequest[] */
    #[Assert\Valid]
    public array $lancamentos = [];
}
