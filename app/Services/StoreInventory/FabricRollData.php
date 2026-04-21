<?php

namespace App\Services\StoreInventory;

use InvalidArgumentException;

class FabricRollData
{
    /** @var int */
    public $unit_id;

    /** @var int */
    public $roll_no;

    /** @var string */
    public $receive_date;

    /** @var string */
    public $time;

    /** @var int */
    public $operation;

    /**
     * @param int $unit_id
     * @param int $roll_no
     * @param string $receive_date
     * @param string $time
     * @param int $operation
     */
    public function __construct($unit_id, $roll_no, $receive_date, $time, $operation)
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $receive_date)) {
            throw new InvalidArgumentException('Invalid receive_date format. Expected Y-m-d.');
        }

        if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $time)) {
            throw new InvalidArgumentException('Invalid time format. Expected H:i:s.');
        }

        if (!in_array($operation, [
            RollReceiveService::OPERATION_INITIAL_INVENTORY,
            RollReceiveService::OPERATION_RECEIVE_FROM_TRANSFER,
        ], true)) {
            throw new InvalidArgumentException('Invalid operation.');
        }

        $this->unit_id = (int) $unit_id;
        $this->roll_no = (int) $roll_no;
        $this->receive_date = $receive_date;
        $this->time = $time;
        $this->operation = (int) $operation;
    }

    /**
     * @return array
     */
    public function toArray()
    {
        return [
            'unit_id' => $this->unit_id,
            'roll_no' => $this->roll_no,
            'receive_date' => $this->receive_date,
            'time' => $this->time,
            'operation' => $this->operation,
        ];
    }
}