<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class AuditObserver
{
    private const EXCLUDED = ['id', 'created_at', 'updated_at', 'deleted_at'];

    public function created(Model $model): void
    {
        $this->write($model, 'created', $this->snapshot($model, true));
    }

    public function updated(Model $model): void
    {
        $changes = [];
        foreach ($model->getChanges() as $column => $new) {
            if (in_array($column, self::EXCLUDED, true)) {
                continue;
            }
            $changes[$column] = ['old' => $model->getOriginal($column), 'new' => $new];
        }

        // restore() memicu updated (deleted_at berubah): changes kosong, jangan ditulis
        if ($changes === []) {
            return;
        }

        $this->write($model, 'updated', $changes);
    }

    public function deleted(Model $model): void
    {
        $this->write($model, 'deleted', $this->snapshot($model, false));
    }

    public function restored(Model $model): void
    {
        $this->write($model, 'restored', $this->snapshot($model, true));
    }

    /** Semua kolom: created/restored old = null, deleted new = null. */
    private function snapshot(Model $model, bool $isNew): array
    {
        $changes = [];
        foreach ($model->getAttributes() as $column => $value) {
            if (in_array($column, self::EXCLUDED, true)) {
                continue;
            }
            $changes[$column] = $isNew
                ? ['old' => null, 'new' => $value]
                : ['old' => $value, 'new' => null];
        }

        return $changes;
    }

    private function write(Model $model, string $action, array $changes): void
    {
        Log::channel('audit')->info(strtolower(class_basename($model)) . '.' . $action, [
            'user_id' => auth('api')->id(),
            'id' => $model->getKey(),
            'changes' => $changes,
        ]);
    }
}