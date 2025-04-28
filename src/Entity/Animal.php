<?php

namespace App\Entity;

use App\Repository\AnimalRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AnimalRepository::class)]
class Animal
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $race = null;

    #[ORM\Column(nullable: true)]
    private ?int $age = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $sexe = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $espece = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $taille = null;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $poids = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $couleur = null;

    #[ORM\Column(nullable: true)]
    private ?bool $sterilise = null;

    #[ORM\Column(nullable: true)]
    private ?bool $vaccine = null;

    #[ORM\Column(nullable: true)]
    private ?bool $identifie = null;

    #[ORM\Column(nullable: true)]
    private ?bool $carnetSante = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $antecedents = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $caractere = null;

    #[ORM\Column(nullable: true)]
    private ?bool $sociableAnimaux = null;

    #[ORM\Column(nullable: true)]
    private ?bool $sociableEnfants = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $habitudes = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $lieu = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $ville = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $environnement = null;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $fraisAdoption = null;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $dateArrivee = null;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $datePublication = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $statut = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): self
    {
        $this->image = $image;
        return $this;
    }

    public function getRace(): ?string
    {
        return $this->race;
    }

    public function setRace(?string $race): self
    {
        $this->race = $race;
        return $this;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(?int $age): self
    {
        $this->age = $age;
        return $this;
    }

    public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(?string $sexe): self
    {
        $this->sexe = $sexe;
        return $this;
    }

    public function getEspece(): ?string
    {
        return $this->espece;
    }

    public function setEspece(?string $espece): self
    {
        $this->espece = $espece;
        return $this;
    }

    public function getTaille(): ?string
    {
        return $this->taille;
    }

    public function setTaille(?string $taille): self
    {
        $this->taille = $taille;
        return $this;
    }

    public function getPoids(): ?float
    {
        return $this->poids;
    }

    public function setPoids(?float $poids): self
    {
        $this->poids = $poids;
        return $this;
    }

    public function getCouleur(): ?string
    {
        return $this->couleur;
    }

    public function setCouleur(?string $couleur): self
    {
        $this->couleur = $couleur;
        return $this;
    }

    public function isSterilise(): ?bool
    {
        return $this->sterilise;
    }

    public function setSterilise(?bool $sterilise): self
    {
        $this->sterilise = $sterilise;
        return $this;
    }

    public function isVaccine(): ?bool
    {
        return $this->vaccine;
    }

    public function setVaccine(?bool $vaccine): self
    {
        $this->vaccine = $vaccine;
        return $this;
    }

    public function isIdentifie(): ?bool
    {
        return $this->identifie;
    }

    public function setIdentifie(?bool $identifie): self
    {
        $this->identifie = $identifie;
        return $this;
    }

    public function isCarnetSante(): ?bool
    {
        return $this->carnetSante;
    }

    public function setCarnetSante(?bool $carnetSante): self
    {
        $this->carnetSante = $carnetSante;
        return $this;
    }

    public function getAntecedents(): ?string
    {
        return $this->antecedents;
    }

    public function setAntecedents(?string $antecedents): self
    {
        $this->antecedents = $antecedents;
        return $this;
    }

    public function getCaractere(): ?string
    {
        return $this->caractere;
    }

    public function setCaractere(?string $caractere): self
    {
        $this->caractere = $caractere;
        return $this;
    }

    public function isSociableAnimaux(): ?bool
    {
        return $this->sociableAnimaux;
    }

    public function setSociableAnimaux(?bool $sociableAnimaux): self
    {
        $this->sociableAnimaux = $sociableAnimaux;
        return $this;
    }

    public function isSociableEnfants(): ?bool
    {
        return $this->sociableEnfants;
    }

    public function setSociableEnfants(?bool $sociableEnfants): self
    {
        $this->sociableEnfants = $sociableEnfants;
        return $this;
    }

    public function getHabitudes(): ?string
    {
        return $this->habitudes;
    }

    public function setHabitudes(?string $habitudes): self
    {
        $this->habitudes = $habitudes;
        return $this;
    }

    public function getLieu(): ?string
    {
        return $this->lieu;
    }

    public function setLieu(?string $lieu): self
    {
        $this->lieu = $lieu;
        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(?string $ville): self
    {
        $this->ville = $ville;
        return $this;
    }

    public function getEnvironnement(): ?string
    {
        return $this->environnement;
    }

    public function setEnvironnement(?string $environnement): self
    {
        $this->environnement = $environnement;
        return $this;
    }

    public function getFraisAdoption(): ?float
    {
        return $this->fraisAdoption;
    }

    public function setFraisAdoption(?float $fraisAdoption): self
    {
        $this->fraisAdoption = $fraisAdoption;
        return $this;
    }

    public function getDateArrivee(): ?\DateTimeInterface
    {
        return $this->dateArrivee;
    }

    public function setDateArrivee(?\DateTimeInterface $dateArrivee): self
    {
        $this->dateArrivee = $dateArrivee;
        return $this;
    }

    public function getDatePublication(): ?\DateTimeInterface
    {
        return $this->datePublication;
    }

    public function setDatePublication(?\DateTimeInterface $datePublication): self
    {
        $this->datePublication = $datePublication;
        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(?string $statut): self
    {
        $this->statut = $statut;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function __toString(): string
    {
        return $this->nom ?? 'Animal';
    }
}