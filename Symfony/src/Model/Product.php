<?php

namespace App\Model;

use Symfony\Component\Validator\Constraints as Assert;

class Product
{
    public ?int $id = null;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public ?string $name = null;

    public ?string $description = null;

    #[Assert\NotBlank]
    #[Assert\PositiveOrZero]
    public ?float $price = null;
}
