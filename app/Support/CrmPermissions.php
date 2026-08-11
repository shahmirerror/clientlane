<?php

namespace App\Support;

use App\Models\Activity;
use App\Models\ActivityReport;
use App\Models\ApiDocumentation;
use App\Models\AuditLog;
use App\Models\Automation;
use App\Models\Backup;
use App\Models\Calendar;
use App\Models\Call;
use App\Models\Campaign;
use App\Models\Channel;
use App\Models\Company;
use App\Models\Contact;
use App\Models\ContactList;
use App\Models\ContactReport;
use App\Models\CustomField;
use App\Models\Dashboard;
use App\Models\Deal;
use App\Models\Department;
use App\Models\Email;
use App\Models\Employee;
use App\Models\FinancialReport;
use App\Models\Form;
use App\Models\FormField;
use App\Models\FormSubmission;
use App\Models\Inbox;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\Milestone;
use App\Models\Note;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Project;
use App\Models\Report;
use App\Models\SalesReport;
use App\Models\Support;
use App\Models\Tag;
use App\Models\Task;
use App\Models\Template;
use App\Models\User;
use App\Models\Visit;
use App\Models\Webhook;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

final class CrmPermissions
{
    private const ACTIONS = [
        'view_any',
        'view',
        'create',
        'update',
        'delete',
        'delete_any',
        'restore',
        'restore_any',
        'force_delete',
        'force_delete_any',
        'replicate',
        'reorder',
    ];

    private const MODELS = [
        Activity::class,
        ActivityReport::class,
        AuditLog::class,
        ApiDocumentation::class,
        Backup::class,
        Calendar::class,
        Campaign::class,
        Call::class,
        Channel::class,
        Company::class,
        Contact::class,
        ContactReport::class,
        ContactList::class,
        CustomField::class,
        Dashboard::class,
        Deal::class,
        Department::class,
        Email::class,
        Employee::class,
        FinancialReport::class,
        Form::class,
        FormField::class,
        FormSubmission::class,
        Inbox::class,
        Lead::class,
        Meeting::class,
        Milestone::class,
        Note::class,
        Organization::class,
        Project::class,
        Product::class,
        Report::class,
        SalesReport::class,
        Support::class,
        Tag::class,
        Task::class,
        Template::class,
        User::class,
        Visit::class,
        Webhook::class,
        Automation::class,
    ];

    public static function sync(): Role
    {
        $permissions = [];

        foreach (self::MODELS as $modelClass) {
            $table = (new $modelClass)->getTable();

            foreach (self::ACTIONS as $action) {
                $permissions[] = Permission::findOrCreate("{$action}_{$table}", 'web');
            }
        }

        foreach (config('workflow-manager.permissions', []) as $permission) {
            $permissions[] = Permission::findOrCreate($permission, 'web');
        }

        $role = Role::findOrCreate('super-admin', 'web');
        $role->syncPermissions($permissions);

        return $role;
    }
}
