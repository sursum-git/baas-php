<?php

namespace App\ApiResource\Payments;

use App\Enum\Environment;
use App\Dto\Transport\TlsOptions;
use Symfony\Component\Validator\Constraints as Assert;

abstract class AbstractBbPaymentInput
{
    public Environment $environment = Environment::HOMOLOGACAO;

    #[Assert\NotBlank]
    public string $clientId = '';

    #[Assert\NotBlank]
    public string $clientSecret = '';

    #[Assert\NotBlank]
    public string $developerApplicationKey = '';

    /** @var string[] */
    #[Assert\All([new Assert\Type('string')])]
    public array $scopes = [];

    #[Assert\Valid]
    public ?TlsOptions $tls = null;

    public ?string $id = null;
}
