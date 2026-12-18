<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReorderTasksRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'project' => ['required', 'integer', 'min:1'],
            'task_ids' => ['required', 'array', 'list'],
            'task_ids.*' => ['required', 'integer:strict', 'min:1', 'distinct'],
        ];
    }
}
