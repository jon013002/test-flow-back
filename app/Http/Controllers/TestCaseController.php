<?php

namespace App\Http\Controllers;

use App\DTOs\TestCaseData;
use App\Models\TestCase;

use App\Http\Requests\TestCases\StoreTestCaseRequest;
use App\Http\Requests\TestCases\UpdateTestCaseRequest;

use App\Http\Resources\TestCaseResource;

use App\Services\TestCaseService;
use App\Traits\HTTPResponses;
use Illuminate\Http\Response;

class TestCaseController extends Controller
{
    use HTTPResponses;

    public function __construct(
        protected TestCaseService $testCaseService
    ) {}

    public function index()
    {
        // 🚧 Work in on
    }

    public function store(StoreTestCaseRequest $request)
    {
        $data = TestCaseData::fromStoreRequest($request);
        $testCase = $this->testCaseService->create($data->toArray());

        return $this->success(
            new TestCaseResource($testCase),
            'POST',
            'Test Case registered successfully',
            Response::HTTP_CREATED,
        );
    }

    public function show(TestCase $testCase)
    {
        $testCase = $this->testCaseService->show($testCase->id);

        return $this->success(
            new TestCaseResource($testCase),
            'GET',
            'Test Case retrieved successfully',
            Response::HTTP_OK,
        );
    }

    public function update(UpdateTestCaseRequest $request, TestCase $testCase)
    {
        $data = TestCaseData::fromUpdateRequest($request);
        $testCase = $this->testCaseService->update($testCase->id, $data->toArray());

        return $this->success(
            new TestCaseResource($testCase),
            'PUT',
            'Test Case registered successfully',
            Response::HTTP_OK,
        );
    }

    public function destroy(TestCase $testCase)
    {
        $this->testCaseService->delete($testCase->id);

        return $this->success(
            [],
            'GET',
            'Test Case deleted successfully',
            Response::HTTP_OK,
        );
    }
}
