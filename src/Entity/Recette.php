<?php

namespace App\Entity;

use App\Enum\Objectif;
use App\Enum\Categorie;
use App\Enum\Difficulte;
use App\Enum\TypeRecette;
use App\Repository\RecetteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RecetteRepository::class)]
class Recette
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(type: 'text')]
    private ?string $description = null;

    // Valeurs nutritionnelles par personne
    #[ORM\Column]
    private ?float $calories = null;

    #[ORM\Column]
    private ?float $matieresGrasses = null;

    #[ORM\Column]
    private ?float $glucides = null;

    #[ORM\Column]
    private ?float $proteines = null;

    #[ORM\Column]
    private ?float $fibres = null;

    // Prix par personne
    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $prix = null;

    #[ORM\Column(enumType: Objectif::class)]
    private ?Objectif $objectif = null;

    #[ORM\Column(enumType: Categorie::class)]
    private ?Categorie $categorie = null;

    #[ORM\Column(enumType: Difficulte::class)]
    private ?Difficulte $difficulte = null;

    #[ORM\Column(enumType: TypeRecette::class)]
    private ?TypeRecette $type = null;

    #[ORM\Column]
    private ?int $tempsPreparation = null;

    #[ORM\Column]
    private ?int $nombrePersonnes = null;

    #[ORM\ManyToOne(inversedBy: 'recettes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $createdBy = null;

    /**
     * @var Collection<int, RecetteIngredient>
     */
    #[ORM\OneToMany(
        targetEntity: RecetteIngredient::class,
        mappedBy: 'recette',
        orphanRemoval: true,
        cascade: ['persist']
    )]
    private Collection $recetteIngredients;

    public function __construct()
    {
        $this->recetteIngredients = new ArrayCollection();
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getCalories(): ?float
    {
        return $this->calories;
    }

    public function setCalories(float $calories): static
    {
        $this->calories = $calories;

        return $this;
    }

    public function getMatieresGrasses(): ?float
    {
        return $this->matieresGrasses;
    }

    public function setMatieresGrasses(float $matieresGrasses): static
    {
        $this->matieresGrasses = $matieresGrasses;

        return $this;
    }

    public function getGlucides(): ?float
    {
        return $this->glucides;
    }

    public function setGlucides(float $glucides): static
    {
        $this->glucides = $glucides;

        return $this;
    }

    public function getProteines(): ?float
    {
        return $this->proteines;
    }

    public function setProteines(float $proteines): static
    {
        $this->proteines = $proteines;

        return $this;
    }

    public function getFibres(): ?float
    {
        return $this->fibres;
    }

    public function setFibres(float $fibres): static
    {
        $this->fibres = $fibres;

        return $this;
    }

    public function getPrix(): ?string
    {
        return $this->prix;
    }

    public function setPrix(string $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getObjectif(): ?Objectif
    {
        return $this->objectif;
    }

    public function setObjectif(Objectif $objectif): static
    {
        $this->objectif = $objectif;

        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(Categorie $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getDifficulte(): ?Difficulte
    {
        return $this->difficulte;
    }

    public function setDifficulte(Difficulte $difficulte): static
    {
        $this->difficulte = $difficulte;

        return $this;
    }

    public function getType(): ?TypeRecette
    {
        return $this->type;
    }

    public function setType(TypeRecette $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getTempsPreparation(): ?int
    {
        return $this->tempsPreparation;
    }

    public function setTempsPreparation(int $tempsPreparation): static
    {
        $this->tempsPreparation = $tempsPreparation;

        return $this;
    }

    public function getNombrePersonnes(): ?int
    {
        return $this->nombrePersonnes;
    }

    public function setNombrePersonnes(int $nombrePersonnes): static
    {
        $this->nombrePersonnes = $nombrePersonnes;

        return $this;
    }

    public function getCreatedBy(): ?User
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?User $createdBy): static
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    /**
     * @return Collection<int, RecetteIngredient>
     */
    public function getRecetteIngredients(): Collection
    {
        return $this->recetteIngredients;
    }

    public function addRecetteIngredient(RecetteIngredient $recetteIngredient): static
    {
        if (!$this->recetteIngredients->contains($recetteIngredient)) {
            $this->recetteIngredients->add($recetteIngredient);
            $recetteIngredient->setRecette($this);
        }

        return $this;
    }

    public function removeRecetteIngredient(RecetteIngredient $recetteIngredient): static
    {
        if ($this->recetteIngredients->removeElement($recetteIngredient)
            && $recetteIngredient->getRecette() === $this) {
            $recetteIngredient->setRecette(null);
        }

        return $this;
    }
}