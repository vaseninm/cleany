<?php

namespace App\Entity;

use App\Entity\Traits\Timestamps;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class TimeSlot
{
    use Timestamps;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'timeSlots')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Location $location = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $startsAt;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $endsAt;

    #[ORM\Column(type: 'integer')]
    private int $capacity = 1;

    #[ORM\OneToMany(mappedBy: 'timeSlot', targetEntity: Booking::class, orphanRemoval: true)]
    private Collection $bookings;

    #[ORM\OneToMany(mappedBy: 'timeSlot', targetEntity: PriceQuote::class, orphanRemoval: true)]
    private Collection $priceQuotes;

    public function __construct()
    {
        $this->bookings = new ArrayCollection();
        $this->priceQuotes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLocation(): ?Location
    {
        return $this->location;
    }

    public function setLocation(?Location $location): self
    {
        $this->location = $location;

        return $this;
    }

    public function getStartsAt(): \DateTimeImmutable
    {
        return $this->startsAt;
    }

    public function setStartsAt(\DateTimeImmutable $startsAt): self
    {
        $this->startsAt = $startsAt;

        return $this;
    }

    public function getEndsAt(): \DateTimeImmutable
    {
        return $this->endsAt;
    }

    public function setEndsAt(\DateTimeImmutable $endsAt): self
    {
        $this->endsAt = $endsAt;

        return $this;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }

    public function setCapacity(int $capacity): self
    {
        $this->capacity = $capacity;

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
            $booking->setTimeSlot($this);
        }

        return $this;
    }

    public function removeBooking(Booking $booking): self
    {
        if ($this->bookings->removeElement($booking)) {
            if ($booking->getTimeSlot() === $this) {
                $booking->setTimeSlot(null);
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
            $priceQuote->setTimeSlot($this);
        }

        return $this;
    }

    public function removePriceQuote(PriceQuote $priceQuote): self
    {
        if ($this->priceQuotes->removeElement($priceQuote)) {
            if ($priceQuote->getTimeSlot() === $this) {
                $priceQuote->setTimeSlot(null);
            }
        }

        return $this;
    }
}
