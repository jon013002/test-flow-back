<?php

namespace App\Models;

use App\Enum\TestCaseStatus;
use App\Helpers\Formatters;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestCase extends BaseModel
{
    use HasUuids;

    protected $fillable = [
        'module_id',
        'code',
        'name',
        'date',
        'status',
        'enviroment',
    ];

    protected $casts = [
        'status' => TestCaseStatus::class,
    ];

    protected static function booted()
    {
        static::creating(function ($testCase) {
            if (!$testCase->code) {
                $testCase->code = Formatters::generateCode($testCase->module_id);
            }
        });
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
