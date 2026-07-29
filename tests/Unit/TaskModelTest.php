<?php

namespace Tests\Unit;

use App\Enums\TaskStatus;
use App\Models\Task;
use Tests\TestCase;
use Xentixar\WorkflowManager\Contracts\WorkflowsContract;

class TaskModelTest extends TestCase
{
    public function test_task_declares_the_status_enum_for_workflow_discovery(): void
    {
        $this->assertSame(TaskStatus::class, Task::getStates());
        $this->assertInstanceOf(WorkflowsContract::class, new Task);
    }

    public function test_task_allows_the_workflow_backed_fields_to_be_filled(): void
    {
        $task = new Task([
            'contact_id' => 10,
            'deal_id' => 20,
            'title' => 'Call customer',
            'description' => 'Discuss renewal',
            'status' => TaskStatus::Pending->value,
            'due_date' => '2026-07-30 12:00:00',
        ]);

        $this->assertSame(10, $task->contact_id);
        $this->assertSame(20, $task->deal_id);
        $this->assertSame('Call customer', $task->title);
        $this->assertSame(TaskStatus::Pending, $task->status);
        $this->assertSame('2026-07-30 12:00:00', $task->due_date->format('Y-m-d H:i:s'));
    }
}
