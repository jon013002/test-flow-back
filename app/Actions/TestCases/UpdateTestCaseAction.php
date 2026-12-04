<?php

namespace App\Actions\TestCases;

use App\Models\TestCase;
use App\Repositories\Interfaces\TestCaseRepositoryInterface;

class UpdateTestCaseAction
{
    public function __construct(
        private TestCaseRepositoryInterface $testCaseRepo,
    ) {}

    public function execute(string $id, array $data): ?TestCase
    {
        $this->testCaseRepo->findById($id);
        return $this->testCaseRepo->update($id, $data);
    }
}
