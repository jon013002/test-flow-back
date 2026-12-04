<?php

namespace App\Actions\TestCases;

use App\Repositories\Interfaces\TestCaseRepositoryInterface;

class DeleteTestCaseAction
{
    public function __construct(
        protected TestCaseRepositoryInterface $testCaseRepo,
    ) {}

    public function execute(string $id): bool
    {
        $this->testCaseRepo->findById($id);
        return $this->testCaseRepo->delete($id);
    }
}
