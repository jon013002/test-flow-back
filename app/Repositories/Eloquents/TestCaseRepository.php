<?php

namespace App\Repositories\Eloquents;

use App\Models\TestCase;
use App\Repositories\Interfaces\TestCaseRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class TestCaseRepository implements TestCaseRepositoryInterface
{
    public function __construct(
        protected TestCase $testCase,
    ) {}

    // 🚧 Workin on
    public function findAll(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->testCase->query()
            ->when(
                $filters['name'] ?? null,
                fn($query, $name) =>
                $query->where('name', 'like', "%$name%")
            )
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function create(array $data): TestCase
    {
        return $this->testCase->create($data);
    }

    public function findById(string $id): ?TestCase
    {
        return $this->testCase->findOrFail($id);
    }

    public function update(string $id, array $data): TestCase
    {
        $testCase = $this->findById($id);
        if (!$testCase) {
            throw new \Exception("Test case not found");
        }

        $testCase->update($data);
        return $testCase;
    }

    public function delete(string $id): bool
    {
        $testCase = $this->findById($id);
        if (!$testCase) {
            return false;
        }
        return $testCase->delete();
    }
}
