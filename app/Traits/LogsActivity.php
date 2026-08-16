<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    public static function bootLogsActivity()
    {
        static::created(fn ($model) => $model->recordActivity('created'));
        static::updated(fn ($model) => $model->recordActivity('updated'));
        static::deleted(fn ($model) => $model->recordActivity('deleted'));
    }

    public function recordActivity(string $action): void
    {
        if (!Auth::check()) {
            return; // no logged-in staff = don't log (e.g. public booking form)
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'subject_type' => static::class,
            'subject_id' => $this->id,
            'subject_label' => $this->activityLabel(),
            'changes' => $action === 'updated' ? $this->getChanges() : null,
        ]);
    }

    public function activityLabel(): string
    {
        return class_basename($this) . ' #' . $this->id;
    }
}
