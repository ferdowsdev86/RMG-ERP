<?php

namespace App\Services\StoreInventory;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class RollReceiveService
{
    /** @var string */
    protected $_table = 'mbm_store_inventory.roll_receives';

    const OPERATION_INITIAL_INVENTORY = 1;
    const OPERATION_RECEIVE_FROM_TRANSFER = 2;

    /** @var array */
    protected $_operations = [
        self::OPERATION_INITIAL_INVENTORY => 'Initial',
        self::OPERATION_RECEIVE_FROM_TRANSFER => 'Transfer',
    ];

    /** @var int */
    protected $bulkInsertChunkSize = 1000;

    /**
     * Create a base query for roll receives.
     *
     * @return \Illuminate\Database\Query\Builder
     */
    protected function query()
    {
        return DB::table($this->_table);
    }

    /**
     * Get all distinct receive dates for a unit + operation + rolls.
     *
     * @param int $unitId
     * @param int $operation
     * @param array $rollNos
     * @return array
     */
    public function getReceiveDatesByRolls($unitId, $operation, array $rollNos)
    {
        $rollNos = array_values(array_unique(array_filter($rollNos, function ($rollNo) {
            return $rollNo !== null && $rollNo !== '';
        })));

        if (empty($rollNos)) {
            return [];
        }

        return $this->query()
            ->where('unit_id', $unitId)
            ->where('operation', $operation)
            ->whereIn('roll_no', $rollNos)
            ->orderBy('receive_date')
            ->distinct()
            ->pluck('receive_date')
            ->toArray();
    }

    /**
     * Get roll_no => receive_date map for a unit + operation + rolls.
     * Useful if you need per-roll receive date.
     *
     * @param int $unitId
     * @param int $operation
     * @param array $rollNos
     * @return array
     */
    public function getReceiveDateMapByRolls($unitId, $operation, array $rollNos)
    {
        $rollNos = array_values(array_unique(array_filter($rollNos, function ($rollNo) {
            return $rollNo !== null && $rollNo !== '';
        })));

        if (empty($rollNos)) {
            return [];
        }

        return $this->query()
            ->select('roll_no', DB::raw('MIN(receive_date) as receive_date'))
            ->where('unit_id', $unitId)
            ->where('operation', $operation)
            ->whereIn('roll_no', $rollNos)
            ->groupBy('roll_no')
            ->pluck('receive_date', 'roll_no')
            ->toArray();
    }

    /**
     * Get minimum receive date for a particular unit and operation.
     *
     * @param int $unitId
     * @param int $operation
     * @return string|null
     */
    public function getMinReceiveDate($unitId, $operation)
    {
        return $this->query()
            ->where('unit_id', $unitId)
            ->where('operation', $operation)
            ->min('receive_date');
    }

    /**
     * Get minimum receive date for a particular unit and operation.
     *
     * @param int $unitId
     * @param int $operation
     * @return string|null
     */
    public function getMaxReceiveDate($unitId, $operation)
    {
        return $this->query()
            ->where('unit_id', $unitId)
            ->where('operation', $operation)
            ->max('receive_date');
    }

    /**
     * Get minimum receive date for a particular unit, operation and rolls.
     *
     * @param int $unitId
     * @param int $operation
     * @param array $rollNos
     * @return string|null
     */
    public function getMinReceiveDateByRolls($unitId, $operation, array $rollNos)
    {
        $rollNos = array_values(array_unique(array_filter($rollNos, function ($rollNo) {
            return $rollNo !== null && $rollNo !== '';
        })));

        if (empty($rollNos)) {
            return null;
        }

        return $this->query()
            ->where('unit_id', $unitId)
            ->where('operation', $operation)
            ->whereIn('roll_no', $rollNos)
            ->min('receive_date');
    }/**
     * Get minimum receive date for a particular unit, operation and rolls.
     *
     * @param int $unitId
     * @param int $operation
     * @param array $rollNos
     * @return string|null
     */
    public function getMaxReceiveDateByRolls($unitId, $operation, array $rollNos)
    {
        $rollNos = array_values(array_unique(array_filter($rollNos, function ($rollNo) {
            return $rollNo !== null && $rollNo !== '';
        })));

        if (empty($rollNos)) {
            return null;
        }

        return $this->query()
            ->where('unit_id', $unitId)
            ->where('operation', $operation)
            ->whereIn('roll_no', $rollNos)
            ->max('receive_date');
    }

    /**
     * Apply receive date range filter to another query.
     *
     * @param \Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder $query
     * @param string $column
     * @param string|null $fromDate
     * @param string|null $toDate
     * @return mixed
     */
    public function applyReceiveDateRange($query, $column, $fromDate, $toDate)
    {
        return $query->where(function ($q) use ($column, $fromDate, $toDate) {
            if ($fromDate && $toDate) {
                $q->whereBetween($column, [$fromDate, $toDate]);
            } elseif ($fromDate) {
                $q->whereDate($column, '>=', $fromDate);
            } elseif ($toDate) {
                $q->whereDate($column, '<=', $toDate);
            }
        });
    }

    /**
     * Apply report date filter using roll receive min date as from date.
     *
     * @param mixed $query
     * @param string $column
     * @param int $unitId
     * @param int $operation
     * @param string|null $toDate
     * @param array $rollNos
     * @return mixed
     */
    public function applyMinReceiveDateFilter($query, $column, $unitId, $operation, $toDate = null, array $rollNos = [])
    {
        $fromDate = empty($rollNos)
            ? $this->getMinReceiveDate($unitId, $operation)
            : $this->getMinReceiveDateByRolls($unitId, $operation, $rollNos);

        return $this->applyReceiveDateRange($query, $column, $fromDate, $toDate);
    }

    /**
     * Apply report date filter using roll receive min date as from date.
     *
     * @param mixed $query
     * @param string $column
     * @param int $unitId
     * @param int $operation
     * @param string|null $toDate
     * @param array $rollNos
     * @return mixed
     */
    public function applyMaxReceiveDateFilter($query, $column, $unitId, $operation, $toDate = null, array $rollNos = [])
    {
        $fromDate = empty($rollNos)
            ? $this->getMaxReceiveDate($unitId, $operation)
            : $this->getMaxReceiveDateByRolls($unitId, $operation, $rollNos);

        return $this->applyReceiveDateRange($query, $column, $fromDate, $toDate);
    }

    /**
     * @param int $operation
     * @param string $aggregate MIN or MAX
     * @return \Illuminate\Database\Query\Builder
     */
    public function getReceiveDateSubQuery($operation, $aggregate = 'MIN')
    {
        $aggregate = strtoupper($aggregate) === 'MAX' ? 'MAX' : 'MIN';

        return DB::table($this->_table . ' as rr')
            ->select(
                'rr.unit_id',
                'rr.roll_no',
                DB::raw($aggregate . '(rr.receive_date) as receive_date')
            )
            ->where('rr.operation', $operation)
            ->groupBy('rr.unit_id', 'rr.roll_no');
    }

    /**
     * @param array $data
     * @return bool
     */
    public function initialCreate(array $data)
    {
        return $this->create(
            $this->makeFabricRollData($data, self::OPERATION_INITIAL_INVENTORY)
        );
    }

    /**
     * @param array $data
     * @return bool
     */
    public function transferCreate(array $data)
    {
        return $this->create(
            $this->makeFabricRollData($data, self::OPERATION_RECEIVE_FROM_TRANSFER)
        );
    }

    /**
     * @param array $dataSet
     * @param int|null $chunkSize
     * @return bool
     */
    public function bulkInitialCreate(array $dataSet, $chunkSize = null)
    {
        return $this->bulkCreateByOperation(
            $dataSet,
            self::OPERATION_INITIAL_INVENTORY,
            $chunkSize
        );
    }

    /**
     * @param array $dataSet
     * @param int|null $chunkSize
     * @return bool
     */
    public function bulkTransferCreate(array $dataSet, $chunkSize = null)
    {
        return $this->bulkCreateByOperation(
            $dataSet,
            self::OPERATION_RECEIVE_FROM_TRANSFER,
            $chunkSize
        );
    }

    /**
     * Insert DTO objects in chunks.
     *
     * @param FabricRollData[] $dataSet
     * @param int|null $chunkSize
     * @return bool
     */
    public function bulkCreate(array $dataSet, $chunkSize = null)
    {
        if (empty($dataSet)) {
            return true;
        }

        $chunkSize = $this->resolveChunkSize($chunkSize);

        return DB::transaction(function () use ($dataSet, $chunkSize) {
            $rows = array_map(function (FabricRollData $data) {
                return $data->toArray();
            }, $dataSet);

            foreach (array_chunk($rows, $chunkSize) as $chunk) {
                DB::table($this->_table)->insert($chunk);
            }

            return true;
        });
    }

    /**
     * @param FabricRollData $data
     * @return bool
     */
    public function create(FabricRollData $data)
    {
        return DB::table($this->_table)->insert($data->toArray());
    }

    /**
     * @param array $dataSet
     * @param int $operation
     * @param int|null $chunkSize
     * @return bool
     */
    protected function bulkCreateByOperation(array $dataSet, $operation, $chunkSize = null)
    {
        if (empty($dataSet)) {
            return true;
        }

        $chunkSize = $this->resolveChunkSize($chunkSize);

        return DB::transaction(function () use ($dataSet, $operation, $chunkSize) {
            foreach (array_chunk($dataSet, $chunkSize) as $inputChunk) {
                $rows = array_map(function ($data) use ($operation) {
                    return $this->makeFabricRollData($data, $operation)->toArray();
                }, $inputChunk);

                DB::table($this->_table)->insert($rows);
            }

            return true;
        });
    }

    /**
     * @param array $data
     * @param int $operation
     * @return FabricRollData
     */
    protected function makeFabricRollData(array $data, $operation)
    {
        $this->validateRequiredKeys($data, ['unit_id', 'roll_no', 'date', 'time']);

        return new FabricRollData(
            (int) $data['unit_id'],
            (int) $data['roll_no'],
            Carbon::parse($data['date'])->format('Y-m-d'),
            Carbon::parse($data['time'])->format('H:i:s'),
            (int) $operation
        );
    }

    /**
     * @param int|null $chunkSize
     * @return int
     */
    protected function resolveChunkSize($chunkSize)
    {
        $chunkSize = (int) $chunkSize;

        return $chunkSize > 0 ? $chunkSize : $this->bulkInsertChunkSize;
    }

    /**
     * @param array $data
     * @param array $requiredKeys
     * @return void
     */
    protected function validateRequiredKeys(array $data, array $requiredKeys)
    {
        foreach ($requiredKeys as $key) {
            if (!array_key_exists($key, $data)) {
                throw new InvalidArgumentException("Missing required key: {$key}");
            }
        }
    }
}