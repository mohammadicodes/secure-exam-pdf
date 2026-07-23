<?php

namespace App\Models;

use App\Enums\DocumentStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ExamDocument extends Model
{
    use HasUuids;

    protected $fillable = ['title', 'status', 'source_path', 'output_path', 'fingerprint', 'access_token', 'error_message', 'page_count', 'completed_at'];

    protected function casts(): array
    {
        return ['status' => DocumentStatus::class, 'access_token' => 'encrypted', 'completed_at' => 'immutable_datetime'];
    }
}
