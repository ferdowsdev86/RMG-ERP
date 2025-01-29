<?php

namespace App\Packages\ActivityLog;

use Exception;
use Carbon\Carbon;

class ActivityLogger
{
    protected $baseNamespace = 'App\\Packages\\ActivityLog\\';

    protected $data = [];

    /**
     * Prepare the data set for bulk insertation
     * 
     * @param mixed $class
     * @param string $logName
     * @param \Illuminate\Support\Collection $mutatedData
     * @param \Illuminate\Support\Collection $initialData
     * @return array{acted_at: Carbon, acted_by: string, name: string, records: string, subject_id: int, subject_type: string}
     */
    public function prepareData($class, $logName, $mutatedData, $initialData)
    {
        // Find the differences
        foreach ($mutatedData as $id => $record) {
            if (isset($initialData[$id])) {
                $original = $initialData[$id];

                // Compare field by field
                $differences = [];
                foreach ($record as $key => $value) {
                    if ($original->$key !== $value) {
                        $differences[$key] = [
                            'old' => $original->$key,
                            'new' => $value,
                        ];
                    }
                }

                if (!empty($differences)) {
                    $this->data[] = [
                        'records' => json_encode([
                            'differences' => $differences,
                            'record' => collect($record)->toArray(),
                        ]),
                        'subject_type' => $class,
                        'subject_id' => $id,
                        'name' => $logName . ' (Updated)',
                        'acted_by' => auth()->user()->id,
                        'acted_at' => Carbon::now(),
                    ];
                }
            }
        }

        // Log deleted records (present in initial but not in mutated data)
        foreach ($initialData as $id => $record) {
            if (!isset($mutatedData[$id])) {
                $this->data[] = [
                    'records' => json_encode([
                        'status' => 'deleted',
                        'record' => collect($record)->toArray(),
                    ]),
                    'subject_type' => $class,
                    'subject_id' => $id,
                    'name' => $logName . ' (Deleted)',
                    'acted_by' => auth()->user()->id,
                    'acted_at' => Carbon::now(),
                ];
            }
        }

        // Log created records (present in mutated but not in initial data)
        foreach ($mutatedData as $id => $record) {
            if (!isset($initialData[$id])) {
                $this->data[] = [
                    'records' => json_encode([
                        'status' => 'created',
                        'record' => collect($record)->toArray(),
                    ]),
                    'subject_type' => $class,
                    'subject_id' => $id,
                    'name' => $logName . ' (Created)',
                    'acted_by' => auth()->user()->id,
                    'acted_at' => Carbon::now(),
                ];
            }
        }

        return $this->data;
    }

    /**
     * Insert the changed data as log
     * 
     * @param mixed $class
     * @param string $logName
     * @param \Illuminate\Support\Collection $mutatedData
     * @param \Illuminate\Support\Collection $initialData
     * @return array{acted_at: Carbon, acted_by: string, name: string, records: string, subject_id: int, subject_type: string}
     * @throws \Exception
     * @return void
     */
    public function createLog($class, $logName, $module, $mutatedData, $initialData)
    {
        $this->prepareData($class, $logName, $mutatedData, $initialData);

        // Construct the full class name
        $className = $this->baseNamespace . $module . 'ActivityLog';

        // Check if the class exists
        if (!class_exists($className)) {
            throw new Exception("Class {$className} does not exist.");
        }

        // Call the create method
        $className::insert($this->data);
    }

    /**
     * Get Logs
     * 
     * @param mixed $module
     * @param bool{false}|int $paginate
     * @throws \Exception
     */
    public function getLogs($module, $paginate = false)
    {
        // Construct the full class name
        $className = $this->baseNamespace . $module . 'ActivityLog';

        // Check if the class exists
        if (!class_exists($className)) {
            throw new Exception("Class {$className} does not exist.");
        }

        // Fetch logs with or without pagination
        if ($paginate) {
            return $className::paginate($paginate);
        }

        return $className::get();
    }
}