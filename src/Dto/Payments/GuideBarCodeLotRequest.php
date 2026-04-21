<?php

namespace App\Dto\Payments;

use Symfony\Component\Validator\Constraints as Assert;

final class GuideBarCodeLotRequest extends PaymentLotRequest
{
    /** @var GuideBarCodeEntryRequest[] */
    #[Assert\Valid]
    public array $lancamentos = [];
}
