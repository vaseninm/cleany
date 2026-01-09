<?php

namespace App\Entity;

use App\Entity\Traits\Timestamps;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class Payment
{
    use Timestamps;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(length: 30)]
    private string $paymentTargetType;

    #[ORM\Column(type: 'integer')]
    private int $paymentTargetId;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $amount;

    #[ORM\Column(length: 3)]
    private string $currency = 'USD';

    #[ORM\Column(length: 20)]
    private string $status = 'pending';

    #[ORM\Column(length: 50)]
    private string $provider;

    #[ORM\Column(length: 100)]
    private string $providerExternalId;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPaymentTargetType(): string
    {
        return $this->paymentTargetType;
    }

    public function setPaymentTargetType(string $paymentTargetType): self
    {
        $this->paymentTargetType = $paymentTargetType;

        return $this;
    }

    public function getPaymentTargetId(): int
    {
        return $this->paymentTargetId;
    }

    public function setPaymentTargetId(int $paymentTargetId): self
    {
        $this->paymentTargetId = $paymentTargetId;

        return $this;
    }

    public function getAmount(): string
    {
        return $this->amount;
    }

    public function setAmount(string $amount): self
    {
        $this->amount = $amount;

        return $this;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function setCurrency(string $currency): self
    {
        $this->currency = $currency;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getProvider(): string
    {
        return $this->provider;
    }

    public function setProvider(string $provider): self
    {
        $this->provider = $provider;

        return $this;
    }

    public function getProviderExternalId(): string
    {
        return $this->providerExternalId;
    }

    public function setProviderExternalId(string $providerExternalId): self
    {
        $this->providerExternalId = $providerExternalId;

        return $this;
    }
}
