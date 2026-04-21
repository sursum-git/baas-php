<?php

namespace App\Dto\Transport;

use Symfony\Component\Validator\Constraints as Assert;

final class TlsOptions
{
    #[Assert\File]
    public ?string $localCertPath = null;

    #[Assert\File]
    public ?string $localPrivateKeyPath = null;

    #[Assert\File]
    public ?string $caFilePath = null;

    public ?string $passphrase = null;
}
