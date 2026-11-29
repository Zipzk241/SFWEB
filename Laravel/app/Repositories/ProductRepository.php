<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Storage;

class ProductRepository
{
    private const FILE = 'products.json';

    public function all(): array
    {
        return array_values($this->load());
    }

    public function find(int $id): ?object
    {
        return $this->load()[$id] ?? null;
    }

    public function findOrFail(int $id): object
    {
        return $this->find($id) ?? abort(404);
    }

    public function create(array $data): object
    {
        $rows = $this->load();
        $id = $rows ? max(array_keys($rows)) + 1 : 1;
        $product = (object) array_merge(['id' => $id, 'description' => null], $data);
        $rows[$product->id] = $product;
        $this->store($rows);

        return $product;
    }

    public function update(int $id, array $data): void
    {
        $rows = $this->load();
        $rows[$id] = (object) array_merge((array) $rows[$id], $data);
        $this->store($rows);
    }

    public function delete(int $id): void
    {
        $rows = $this->load();
        unset($rows[$id]);
        $this->store($rows);
    }

    private function load(): array
    {
        $rows = [];
        foreach (json_decode(Storage::get(self::FILE) ?? '[]') ?? [] as $row) {
            $rows[$row->id] = $row;
        }

        return $rows;
    }

    private function store(array $rows): void
    {
        Storage::put(self::FILE, json_encode(array_values($rows), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
