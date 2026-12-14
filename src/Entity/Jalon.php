<?php

namespace App\Entity;

use App\Entity\Enum\JalonStatutEnum;
use App\Repository\JalonRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: JalonRepository::class)]
class Jalon
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $date_fin = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTime $heure_debut = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTime $heure_fin = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column(enumType: JalonStatutEnum::class)]
    private ?JalonStatutEnum $statut = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?TypeJalon $typeJalon = null;

    /**
     * @var Collection<int, JalonEtape>
     */
    #[ORM\OneToMany(targetEntity: JalonEtape::class, mappedBy: 'jalon', orphanRemoval: true)]
    private Collection $jalonEtapes;

    public function __construct()
    {
        $this->jalonEtapes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getDateFin(): ?\DateTime
    {
        return $this->date_fin;
    }

    public function setDateFin(?\DateTime $date_fin): static
    {
        $this->date_fin = $date_fin;

        return $this;
    }

    public function getHeureDebut(): ?\DateTime
    {
        return $this->heure_debut;
    }

    public function setHeureDebut(?\DateTime $heure_debut): static
    {
        $this->heure_debut = $heure_debut;

        return $this;
    }

    public function getHeureFin(): ?\DateTime
    {
        return $this->heure_fin;
    }

    public function setHeureFin(?\DateTime $heure_fin): static
    {
        $this->heure_fin = $heure_fin;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getStatut(): ?JalonStatutEnum
    {
        return $this->statut;
    }

    public function setStatut(JalonStatutEnum $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getTypeJalon(): ?TypeJalon
    {
        return $this->typeJalon;
    }

    public function setTypeJalon(?TypeJalon $typeJalon): static
    {
        $this->typeJalon = $typeJalon;

        return $this;
    }

    /**
     * @return Collection<int, JalonEtape>
     */
    public function getJalonEtapes(): Collection
    {
        return $this->jalonEtapes;
    }

    public function addJalonEtape(JalonEtape $jalonEtape): static
    {
        if (!$this->jalonEtapes->contains($jalonEtape)) {
            $this->jalonEtapes->add($jalonEtape);
            $jalonEtape->setJalon($this);
        }

        return $this;
    }

    public function removeJalonEtape(JalonEtape $jalonEtape): static
    {
        if ($this->jalonEtapes->removeElement($jalonEtape)) {
            // set the owning side to null (unless already changed)
            if ($jalonEtape->getJalon() === $this) {
                $jalonEtape->setJalon(null);
            }
        }

        return $this;
    }
}
