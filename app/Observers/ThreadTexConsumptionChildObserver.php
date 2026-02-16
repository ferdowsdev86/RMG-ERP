<?php

namespace App\Observers;

use App\Models\History\ThreadConsumptionLibraryAuditLog;
use App\Models\Merch\ThreadTexConsumptionChild;


class ThreadTexConsumptionChildObserver
{
   public function created(ThreadTexConsumptionChild $model): void
    {
        $this->log($model, 'created', null, $model->getAttributes());
    }

    public function updated(ThreadTexConsumptionChild $model): void
    {
        if ($model->isDirty('deleted_at')) {
            return;
        }

        $changes = $this->filterChanges($model->getChanges());
        $original = $this->filterChanges($model->getOriginal());

        if (empty($changes)) {
            return;
        }

        $this->log($model, 'updated', $original, $changes);
    }

    public function deleted(ThreadTexConsumptionChild $model): void
    {
        $this->log(
            $model,
            'deleted',
            $model->getOriginal(),
            null
        );
    }

    public function restored(ThreadTexConsumptionChild $model): void
    {
        $this->log(
            $model,
            'restored',
            null,
            $model->getAttributes()
        );
    }

    protected function log($model, string $action, $old, $new): void
    {
        ThreadConsumptionLibraryAuditLog::create([
            'table_name' => $model->getTable(),
            'record_id'  => $model->id,
            'action'     => $action,
            'old_values' => $old,
            'new_values' => $new,
            'user_id'    => auth()->id(),
        ]);
    }

    protected function filterChanges(array $data): array
    {
        return collect($data)->except([
            'created_at',
            'updated_at',
            'deleted_at'
        ])->toArray();
    }
}
