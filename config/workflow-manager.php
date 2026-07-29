<?php

return [
    'roles' => [
        'admin' => 'Admin',
        'user' => 'User',
    ],

    'include_parent' => true,

    // The CRM currently protects workflow management through panel authentication.
    // Enable the package policy after assigning the configured permissions.
    'enable_policy' => false,

    'navigation' => [
        'label' => 'Task Workflows',
        'group' => 'Tasks & Workflow',
        'sort' => 1,
        'icon' => 'heroicon-o-arrows-right-left',
        'slug' => 'workflows',
    ],

    'permissions' => [
        'view_any' => 'view_any_workflow',
        'view' => 'view_workflow',
        'create' => 'create_workflow',
        'update' => 'update_workflow',
        'delete' => 'delete_workflow',
        'restore' => 'restore_workflow',
        'force_delete' => 'force_delete_workflow',
        'reorder' => 'reorder_workflow',
        'replicate' => 'replicate_workflow',
    ],

    'ignored_actions' => [
        'create',
    ],
];
