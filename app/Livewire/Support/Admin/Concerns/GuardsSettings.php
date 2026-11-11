<?php

namespace App\Livewire\Support\Admin\Concerns;

use App\Enums\Support\SupportPermission;
use Illuminate\Support\Facades\Auth;

/** Exige support.settings; se invoca en mount, al armar la tabla y en cada acción. */
trait GuardsSettings
{
    protected function guardSettings(): void
    {
        abort_unless(Auth::user()?->can(SupportPermission::SETTINGS), 403);
    }
}
