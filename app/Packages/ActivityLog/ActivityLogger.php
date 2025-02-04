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
    public function prepareData($operationId, $class, $logName, $mutatedData, $initialData, $subjectKey, $meta = [])
    {
        $description = isset($meta['description']) ? $meta['description'] : NULL;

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

                // dump($class, collect($record)->toArray()['id']);
                if (!empty($differences)) {
                    $this->data[] = [
                        'key' => $operationId,
                        'name' => $logName . ' (Updated)',
                        'description' => $description,
                        'subject_id' => collect($record)->toArray()[$subjectKey],
                        'subject_type' => $class,
                        'records' => json_encode([
                            'differences' => $differences,
                            'record' => collect($record)->toArray(),
                        ]),
                        'acted_by' => auth()->user()->id,
                        'acted_at' => Carbon::now(),
                    ];
                }
            }
        }

        // dump($initialData);
        // Log deleted records (present in initial but not in mutated data)
        foreach ($initialData as $id => $record) {
            if (!isset($mutatedData[$id])) {
                $this->data[] = [
                    'key' => $operationId,
                    'name' => $logName . ' (Deleted)',
                    'description' => $description,
                    'subject_id' => collect($record)->toArray()[$subjectKey],
                    'subject_type' => $class,
                    'records' => json_encode([
                        'status' => 'deleted',
                        'record' => collect($record)->toArray(),
                    ]),
                    'acted_by' => auth()->user()->id,
                    'acted_at' => Carbon::now(),
                ];
            }
        }

        // Log created records (present in mutated but not in initial data)
        foreach ($mutatedData as $id => $record) {
            if (!isset($initialData[$id])) {
                $this->data[] = [
                    'key' => $operationId,
                    'name' => $logName . ' (Created)',
                    'description' => $description,
                    'subject_id' => collect($record)->toArray()[$subjectKey],
                    'subject_type' => $class,
                    'records' => json_encode([
                        'status' => 'created',
                        'record' => collect($record)->toArray(),
                    ]),
                    'acted_by' => auth()->user()->id,
                    'acted_at' => Carbon::now(),
                ];
            }
        }
        
        // dump($this->data);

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
    public function createLog($operationId, $class, $logName, $module, $mutatedData, $initialData, $subjectKey = 'id', $meta = [])
    {
        $this->prepareData($operationId, $class, $logName, $mutatedData, $initialData, $subjectKey, $meta);

        // Construct the full class name
        $className = $this->baseNamespace . $module . 'ActivityLog';

        // Check if the class exists
        if (!class_exists($className)) {
            throw new Exception("Class {$className} does not exist.");
        }

        // Call the create method
        if (count($this->data)) {
            $className::insert($this->data);

            $this->data = [];
        }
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