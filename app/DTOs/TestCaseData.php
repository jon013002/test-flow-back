<?php

namespace App\DTOs;

use App\Enum\TestCaseStatus;

use App\Http\Requests\TestCases\StoreTestCaseRequest;
use App\Http\Requests\TestCases\UpdateTestCaseRequest;

class TestCaseData
{
    public function __construct(
        public readonly string $moduleId,
        public readonly string $name,
        public readonly string $date,
        public readonly string $enviroment,
        public readonly ?TestCaseStatus $status,
    )
    {}

    public static function fromStoreRequest(StoreTestCaseRequest $storeTestCaseRequest): self
    {
        return new self(
            moduleId: $storeTestCaseRequest->validated('module_id'),
            name: $storeTestCaseRequest->validated('name'),
            date: $storeTestCaseRequest->validated('date'),
            status: TestCaseStatus::from($storeTestCaseRequest->validated('status')),
            enviroment: $storeTestCaseRequest->validated('enviroment'),
        );
    }

    public static function fromUpdateRequest(UpdateTestCaseRequest $updateTestCaseRequest)
    {
        return new self(
            moduleId: $updateTestCaseRequest->validated('module_id'),
            name: $updateTestCaseRequest->validated('name'),
            date: $updateTestCaseRequest->validated('date'),
            status: TestCaseStatus::from($updateTestCaseRequest->validated('status')),
            enviroment: $updateTestCaseRequest->validated('enviroment'),
        );
    }

    public function toArray(){
        return [
            'module_id' => $this->moduleId,
            'name' => $this->name,
            'date' => $this->date,
            'status' => $this->status->value,
            'enviroment' => $this->enviroment,
        ];
    }
}
