<?php

namespace App\Filament\Resources\Concerns;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

trait HasResourcePermissions
{
    public static function configureTable(Table $table): void
    {
        parent::configureTable($table);

        if (static::supportsSoftDeletes()) {
            $table
                ->pushFilters([TrashedFilter::make()])
                ->pushRecordActions([RestoreAction::make()])
                ->pushToolbarActions([
                    BulkActionGroup::make([
                        RestoreBulkAction::make(),
                    ]),
                ]);
        }
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        return static::supportsSoftDeletes()
            ? $query->withoutGlobalScopes([SoftDeletingScope::class])
            : $query;
    }

    public static function getAuthorizationResponse(string $action, ?Model $record = null): Response
    {
        $user = auth()->user();

        if (! $user?->is_admin) {
            return Response::deny('Administrator access is required.');
        }

        if ($user->hasRole('super-admin')) {
            return Response::allow();
        }

        $permission = Str::snake($action).'_'.(new (static::getModel()))->getTable();

        return $user->can($permission)
            ? Response::allow()
            : Response::deny("Missing permission: {$permission}");
    }

    private static function supportsSoftDeletes(): bool
    {
        return in_array(SoftDeletes::class, class_uses_recursive(static::getModel()), true);
    }
}
