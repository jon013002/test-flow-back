<?php

namespace App\Services;

use App\Actions\TestCases\CreateTestCaseAction;
use App\Actions\TestCases\DeleteTestCaseAction;
use App\Actions\TestCases\UpdateTestCaseAction;

use App\Repositories\Interfaces\TestCaseRepositoryInterface;

class TestCaseService
{
    public function __construct(
        protected CreateTestCaseAction $createTestCaseAction,
        protected DeleteTestCaseAction $deleteTestCaseAction,
        protected UpdateTestCaseAction $updateTestCaseAction,
        protected TestCaseRepositoryInterface $testCaseRepository,
    ) {}

    public function list(array $filters = [], int $perPage = 10)
    {
        return $this->testCaseRepository->findAll($filters, $perPage);
    }

    public function create(array $data)
    {
        return $this->createTestCaseAction->execute($data);
    }

    public function show(string $id)
    {
        return $this->testCaseRepository->findById($id);
    }

    public function update(string $id, array $data)
    {
        return $this->updateTestCaseAction->execute($id, $data);
    }

    public function delete(string $id)
    {
        return $this->deleteTestCaseAction->execute($id);
    }
}
