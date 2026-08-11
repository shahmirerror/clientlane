<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\SoftDeletes;

trait HasRecordLifecycle
{
    use Auditable;
    use SoftDeletes;
}
