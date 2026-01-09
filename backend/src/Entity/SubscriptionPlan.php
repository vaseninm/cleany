<?php

namespace App\Entity;

use App\Entity\Traits\Timestamps;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class SubscriptionPlan
{
    use Timestamps;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(length: 120)]
    private string $name;

    #[ORM\Column(type: 'text')]
    private string $description;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $priceMonthly;

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $washCountPerMonth = null;

    #[ORM\ManyToMany(targetEntity: ServiceType::class, inversedBy: 'subscriptionPlans')]
    #[ORM\JoinTable(name: 'subscription_plan_service_type')]
    private Collection $serviceTypes;

    #[ORM\OneToMany(mappedBy: 'plan', targetEntity: Subscription::class, orphanRemoval: true)]
    private Collection $subscriptions;

    public function __construct()
    {
        $this->serviceTypes = new ArrayCollection();
        $this->subscriptions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getPriceMonthly(): string
    {
        return $this->priceMonthly;
    }

    public function setPriceMonthly(string $priceMonthly): self
    {
        $this->priceMonthly = $priceMonthly;

        return $this;
    }

    public function getWashCountPerMonth(): ?int
    {
        return $this->washCountPerMonth;
    }

    public function setWashCountPerMonth(?int $washCountPerMonth): self
    {
        $this->washCountPerMonth = $washCountPerMonth;

        return $this;
    }

    /**
     * @return Collection<int, ServiceType>
     */
    public function getServiceTypes(): Collection
    {
        return $this->serviceTypes;
    }

    public function addServiceType(ServiceType $serviceType): self
    {
        if (!$this->serviceTypes->contains($serviceType)) {
            $this->serviceTypes->add($serviceType);
            if (!$serviceType->getSubscriptionPlans()->contains($this)) {
                $serviceType->addSubscriptionPlan($this);
            }
        }

        return $this;
    }

    public function removeServiceType(ServiceType $serviceType): self
    {
        if ($this->serviceTypes->removeElement($serviceType)) {
            if ($serviceType->getSubscriptionPlans()->contains($this)) {
                $serviceType->removeSubscriptionPlan($this);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Subscription>
     */
    public function getSubscriptions(): Collection
    {
        return $this->subscriptions;
    }

    public function addSubscription(Subscription $subscription): self
    {
        if (!$this->subscriptions->contains($subscription)) {
            $this->subscriptions->add($subscription);
            $subscription->setPlan($this);
        }

        return $this;
    }

    public function removeSubscription(Subscription $subscription): self
    {
        if ($this->subscriptions->removeElement($subscription)) {
            if ($subscription->getPlan() === $this) {
                $subscription->setPlan(null);
            }
        }

        return $this;
    }
}
