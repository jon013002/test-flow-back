<?php

namespace App\Actions\TestCases;

use App\Models\TestCase;
use App\Repositories\Interfaces\TestCaseRepositoryInterface;

class CreateTestCaseAction
{
    public function __construct(
        private TestCaseRepositoryInterface $testCase,
    ) {}

    public function execute(array $data): TestCase
    {
        return $this->testCase->create($data);
    }
}
