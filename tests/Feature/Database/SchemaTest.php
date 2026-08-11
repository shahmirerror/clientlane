<?php

namespace Tests\Feature\Database;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_core_crm_and_workflow_tables_are_migrated(): void
    {
        $tables = [
            'users',
            'companies',
            'contacts',
            'deals',
            'activities',
            'tasks',
            'notes',
            'emails',
            'forms',
            'form_fields',
            'leads',
            'meetings',
            'projects',
            'visits',
            'calendars',
            'calls',
            'channels',
            'organizations',
            'departments',
            'employees',
            'activity_reports',
            'api_documentations',
            'backups',
            'contact_reports',
            'financial_reports',
            'inboxes',
            'milestones',
            'sales_reports',
            'supports',
            'campaigns',
            'products',
            'dashboards',
            'tags',
            'custom_fields',
            'webhooks',
            'templates',
            'automations',
            'lists',
            'form_submissions',
            'audit_logs',
            'jobs',
            'job_batches',
            'permissions',
            'roles',
            'model_has_permissions',
            'model_has_roles',
            'role_has_permissions',
            'workflows',
            'workflow_states',
            'workflow_transitions',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Expected the [{$table}] table to exist.");
        }
    }

    public function test_workflow_tables_have_the_package_schema(): void
    {
        $this->assertTrue(Schema::hasColumns('workflows', [
            'model_class',
            'workflow_name',
            'role',
        ]));

        $this->assertTrue(Schema::hasColumns('workflow_states', [
            'workflow_id',
            'state',
            'label',
        ]));

        $this->assertTrue(Schema::hasColumns('workflow_transitions', [
            'workflow_id',
            'from_state_id',
            'to_state_id',
        ]));
    }

    public function test_resource_columns_are_available_for_persistence(): void
    {
        $this->assertTrue(Schema::hasColumns('companies', ['city', 'state', 'country']));
        $this->assertTrue(Schema::hasColumn('emails', 'sent_at'));
        $this->assertTrue(Schema::hasColumns('projects', ['start_date', 'end_date']));
    }
}
