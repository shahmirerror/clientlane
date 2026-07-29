<?php

namespace Tests\Unit;

use App\Enums\TaskStatus;
use PHPUnit\Framework\TestCase;

class TaskStatusTest extends TestCase
{
    public function test_status_values_match_the_persisted_database_values(): void
    {
        $this->assertSame('pending', TaskStatus::Pending->value);
        $this->assertSame('completed', TaskStatus::Completed->value);
    }

    public function test_every_status_has_a_human_readable_label(): void
    {
        $this->assertSame([
            'pending' => 'Pending',
            'completed' => 'Completed',
        ], array_column(
            array_map(
                fn (TaskStatus $status): array => [
                    'value' => $status->value,
                    'label' => $status->getLabel(),
                ],
                TaskStatus::cases(),
            ),
            'label',
            'value',
        ));
    }
}
