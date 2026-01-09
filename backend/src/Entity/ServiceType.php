<?php

namespace App\Entity;

use App\Entity\Traits\Timestamps;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class ServiceType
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

    #[ORM\Column(type: 'integer')]
    private int $durationMinutes;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $basePrice;

    #[ORM\Column(type: 'boolean')]
    private bool $active = true;

    #[ORM\OneToMany(mappedBy: 'serviceType', targetEntity: Booking::class, orphanRemoval: true)]
    private Collection $bookings;

    #[ORM\OneToMany(mappedBy: 'serviceType', targetEntity: PriceQuote::class, orphanRemoval: true)]
    private Collection $priceQuotes;

    #[ORM\ManyToMany(targetEntity: SubscriptionPlan::class, mappedBy: 'serviceTypes')]
    private Collection $subscriptionPlans;

    public function __construct()
    {
        $this->bookings = new ArrayCollection();
        $this->priceQuotes = new ArrayCollection();
        $this->subscriptionPlans = new ArrayCollection();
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

    public function getDurationMinutes(): int
    {
        return $this->durationMinutes;
    }

    public function setDurationMinutes(int $durationMinutes): self
    {
        $this->durationMinutes = $durationMinutes;

        return $this;
    }

    public function getBasePrice(): string
    {
        return $this->basePrice;
    }

    public function setBasePrice(string $basePrice): self
    {
        $this->basePrice = $basePrice;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): self
    {
        $this->active = $active;

        return $this;
    }

    /**
     * @return Collection<int, Booking>
     */
    public function getBookings(): Collection
    {
        return $this->bookings;
    }

    public function addBooking(Booking $booking): self
    {
        if (!$this->bookings->contains($booking)) {
            $this->bookings->add($booking);
            $booking->setServiceType($this);
        }

        return $this;
    }

    public function removeBooking(Booking $booking): self
    {
        if ($this->bookings->removeElement($booking)) {
            if ($booking->getServiceType() === $this) {
                $booking->setServiceType(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, PriceQuote>
     */
    public function getPriceQuotes(): Collection
    {
        return $this->priceQuotes;
    }

    public function addPriceQuote(PriceQuote $priceQuote): self
    {
        if (!$this->priceQuotes->contains($priceQuote)) {
            $this->priceQuotes->add($priceQuote);
            $priceQuote->setServiceType($this);
        }

        return $this;
    }

    public function removePriceQuote(PriceQuote $priceQuote): self
    {
        if ($this->priceQuotes->removeElement($priceQuote)) {
            if ($priceQuote->getServiceType() === $this) {
                $priceQuote->setServiceType(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, SubscriptionPlan>
     */
    public function getSubscriptionPlans(): Collection
    {
        return $this->subscriptionPlans;
    }

    public function addSubscriptionPlan(SubscriptionPlan $subscriptionPlan): self
    {
        if (!$this->subscriptionPlans->contains($subscriptionPlan)) {
            $this->subscriptionPlans->add($subscriptionPlan);
            if (!$subscriptionPlan->getServiceTypes()->contains($this)) {
                $subscriptionPlan->addServiceType($this);
            }
        }

        return $this;
    }

    public function removeSubscriptionPlan(SubscriptionPlan $subscriptionPlan): self
    {
        if ($this->subscriptionPlans->removeElement($subscriptionPlan)) {
            if ($subscriptionPlan->getServiceTypes()->contains($this)) {
                $subscriptionPlan->removeServiceType($this);
            }
        }

        return $this;
    }
}
