<?php

namespace App\Repositories\Interfaces;

use App\Models\TestCase;
use Illuminate\Pagination\LengthAwarePaginator;

interface TestCaseRepositoryInterface
{
    public function findAll(array $filters = [], int $perPage = 10): LengthAwarePaginator;
    public function create(array $data): TestCase;
    public function findById(string $id): ?TestCase;
    public function update(string $id, array $data): ?TestCase;
    public function delete(string $id): bool;
}
