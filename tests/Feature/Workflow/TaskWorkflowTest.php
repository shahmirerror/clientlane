<?php

namespace Tests\Feature\Workflow;

use App\Enums\TaskStatus;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use Xentixar\WorkflowManager\Models\Workflow;
use Xentixar\WorkflowManager\Models\WorkflowState;
use Xentixar\WorkflowManager\Models\WorkflowTransition;

class TaskWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_task_status_is_cast_to_the_workflow_enum(): void
    {
        $task = $this->createTask();

        $this->assertSame(TaskStatus::Pending, $task->status);

        $task->update(['status' => TaskStatus::Completed]);

        $this->assertSame(TaskStatus::Completed, $task->refresh()->status);
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => TaskStatus::Completed->value,
        ]);
    }

    public function test_a_task_workflow_can_store_states_and_transitions(): void
    {
        $workflow = Workflow::query()->create([
            'model_class' => (new Task)->getMorphClass(),
            'workflow_name' => 'Task lifecycle',
            'role' => 'admin',
        ]);

        $pending = WorkflowState::query()->create([
            'workflow_id' => $workflow->id,
            'state' => TaskStatus::Pending->value,
            'label' => TaskStatus::Pending->getLabel(),
        ]);

        $completed = WorkflowState::query()->create([
            'workflow_id' => $workflow->id,
            'state' => TaskStatus::Completed->value,
            'label' => TaskStatus::Completed->getLabel(),
        ]);

        $transition = WorkflowTransition::query()->create([
            'workflow_id' => $workflow->id,
            'from_state_id' => $pending->id,
            'to_state_id' => $completed->id,
        ]);

        $this->assertTrue($workflow->states->contains($pending));
        $this->assertTrue($workflow->states->contains($completed));
        $this->assertTrue($workflow->transitions->contains($transition));
        $this->assertSame($pending->id, $transition->fromState->id);
        $this->assertSame($completed->id, $transition->toState->id);
    }

    public function test_deleting_a_workflow_cascades_to_its_graph(): void
    {
        $workflow = Workflow::query()->create([
            'model_class' => Task::class,
            'workflow_name' => 'Disposable workflow',
            'role' => 'admin',
        ]);

        $pending = WorkflowState::query()->create([
            'workflow_id' => $workflow->id,
            'state' => TaskStatus::Pending->value,
            'label' => 'Pending',
        ]);

        $completed = WorkflowState::query()->create([
            'workflow_id' => $workflow->id,
            'state' => TaskStatus::Completed->value,
            'label' => 'Completed',
        ]);

        WorkflowTransition::query()->create([
            'workflow_id' => $workflow->id,
            'from_state_id' => $pending->id,
            'to_state_id' => $completed->id,
        ]);

        $workflow->delete();

        $this->assertDatabaseCount('workflows', 0);
        $this->assertDatabaseCount('workflow_states', 0);
        $this->assertDatabaseCount('workflow_transitions', 0);
    }

    private function createTask(): Task
    {
        $now = now();

        $companyId = DB::table('companies')->insertGetId([
            'name' => 'Example Company',
            'email' => 'company@example.test',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $contactId = DB::table('contacts')->insertGetId([
            'first_name' => 'Test',
            'last_name' => 'Contact',
            'email' => 'contact@example.test',
            'company_id' => $companyId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return Task::query()->create([
            'contact_id' => $contactId,
            'title' => 'Follow up',
            'status' => TaskStatus::Pending,
        ]);
    }
}
