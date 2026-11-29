<?php

namespace App\Repository;

use App\Model\Product;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class ProductRepository
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/var/products.json')]
        private readonly string $file,
    ) {
    }

    /** @return Product[] */
    public function findAll(): array
    {
        return array_map($this->toProduct(...), array_values($this->load()));
    }

    public function find(int $id): ?Product
    {
        $row = $this->load()[$id] ?? null;

        return $row ? $this->toProduct($row) : null;
    }

    public function save(Product $product): void
    {
        $rows = $this->load();
        $product->id ??= $rows ? max(array_keys($rows)) + 1 : 1;
        $rows[$product->id] = get_object_vars($product);
        $this->store($rows);
    }

    public function remove(Product $product): void
    {
        $rows = $this->load();
        unset($rows[$product->id]);
        $this->store($rows);
    }

    private function load(): array
    {
        if (!is_file($this->file)) {
            return [];
        }
        $rows = [];
        foreach (json_decode(file_get_contents($this->file), true) ?? [] as $row) {
            $rows[$row['id']] = $row;
        }

        return $rows;
    }

    private function store(array $rows): void
    {
        file_put_contents($this->file, json_encode(array_values($rows), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    private function toProduct(array $row): Product
    {
        $product = new Product();
        foreach ($row as $key => $value) {
            $product->$key = $value;
        }

        return $product;
    }
}
