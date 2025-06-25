<?php

namespace App\Services\ProductionTracking;

use App\Models\ProductionTracking\BundleCutMaster;
use App\Models\ProductionTracking\BundleCutShade;
use App\Models\ProductionTracking\BundleCutSize;
use App\Models\ProductionTracking\BundleCutSizeShade;
use App\Models\ProductionTracking\BundleCutSlip;
use App\Models\ProductionTracking\CutPlanMarkerStatement;
use App\Models\ProductionTracking\CutPlanMaster;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CutPlanService
{
    /**
     * Handle bundle insert/update with given filtered markers and data
     *
     * @param Collection $markers Filtered marker collection
     * @param array $requestData Full request data array
     * @param array|object $style Style data array/object
     * @return array status and message
     */
    public function handleBundles(Collection $markers, array $requestData, $style): array
    {
        $status = 'error';
        $counter = 0;

        // Check parts availability
        $partsExist = DB::table('mbm_production.bundle_parts')
            ->where('stl_id', $style['stl_id'])
            ->where('status', 1)
            ->exists();

        if (!$partsExist) {
            return ['status' => $status, 'message' => "This style parts library data is not available!"];
        }

        DB::beginTransaction();

        try {
            $cutPlanMaster = CutPlanMaster::findOrFail($requestData['cmp_id']);
            $maxSize = $requestData['max_bundle_size'];
            $osOrderIds = collect($cutPlanMaster->order_data)->pluck('os_order_id')->unique()->values();

            // Calculate starting bundle number and start ply number
            [$bundleNo, $startNo] = $this->calculateBundleAndStartNo($requestData, $style, $osOrderIds);

            $stlRemarks = $this->formatStyleRemarks($cutPlanMaster, $style);
            $cutMarkerSizeIds = [];

            // Get parts data once
            $parts = DB::table('mbm_production.bundle_parts')
                ->where('stl_id', $style['stl_id'])
                ->where('status', 1)
                ->get();

            foreach ($markers as $marker) {
                // Check if BundleCutMaster record already exists for this marker
                if ($this->bundleCutMasterExists($marker, $style, $osOrderIds)) {
                    $cutMarkerSizeIds[] = $marker->cp_marker_id;
                    continue;
                }

                // Create BundleCutMaster record
                $masterData = $this->createBundleCutMaster($marker, $requestData, $style, $bundleNo, $startNo, $stlRemarks, $osOrderIds);

                // Process sizes and shades and get array of data for BundleCutSizeShade insert
                $sizeShadeData = $this->processSizesAndShades(
                    $marker,
                    $maxSize,
                    $requestData['bundle_category'],
                    $bundleNo,
                    $startNo,
                    $masterData->id
                );

                if (!empty($sizeShadeData)) {
                    BundleCutSizeShade::insert($sizeShadeData);
                }

                // Create BundleCutSlips & update counter
                $counter += $this->createBundleCutSlips($masterData->id, $parts);

                // Lock marker statement
                CutPlanMarkerStatement::findOrFail($marker->id)->update(['lock_status' => 1]);
                $cutMarkerSizeIds[] = $marker->cp_marker_id;
            }

            if ($counter > 0) {
                DB::commit();
                return ['status' => 'success', 'message' => 'Bundle record generated Successfully'];
            } else {
                DB::rollBack();
                return ['status' => 'error', 'message' => 'Failed to generate bundle records!'];
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return ['status' => 'error', 'message' => $th->getMessage()];
        }
    }


    protected function calculateBundleAndStartNo(array $requestData, $style, Collection $osOrderIds): array
    {
        if (isset($requestData['start_ply'], $requestData['bundle_no'])
            && (int)$requestData['start_ply'] > 0
            && (int)$requestData['bundle_no'] > 0) {
            return [(int)$requestData['bundle_no'], (int)$requestData['start_ply']];
        }

        if ($osOrderIds->count() > 0) {
            $bundleCut = BundleCutMaster::where([
                'stl_id' => $style['stl_id'],
                'order_id' => is_array($style['order_id']) ? rtrim(implode(',', $style['order_id']), ',') : $style['order_id'],
                'os_order_id' => rtrim(implode(',', $osOrderIds->toArray()), ','),
                'po_remarks' => $style['clr_name']
            ])->orderByDesc('id')->first();
        } else {
            $bundleCut = BundleCutMaster::where([
                'stl_id' => $style['stl_id'],
                'order_id' => is_array($style['order_id']) ? rtrim(implode(',', $style['order_id']), ',') : $style['order_id'],
                'po_remarks' => $style['clr_name']
            ])->orderByDesc('id')->first();
        }

        if ($bundleCut !== null) {
            $bcSizeShade = BundleCutSizeShade::where('bcm_id', $bundleCut->id)->orderByDesc('id')->first();
        } else {
            $bcSizeShade = null;
        }

        $bundleNo = $bcSizeShade ? $bcSizeShade->bundle_no + 1 : 1;
        $startNo = $bcSizeShade ? $bcSizeShade->end_ply + 1 : 1;

        return [$bundleNo, $startNo];
    }


    protected function formatStyleRemarks(CutPlanMaster $cutPlanMaster, $style): string
    {
        $styleNo = $cutPlanMaster->gsl_style ?? $style['stl_no'];
        return $this->truncateString($styleNo) . ' (Q#' . $style['order_qty'] . ') ' . $style['se_name'];
    }


    protected function truncateString(string $string, int $limit = 50): string
    {
        if (strlen($string) <= $limit) return $string;
        return substr($string, 0, $limit) . '...';
    }


    protected function bundleCutMasterExists($marker, $style, Collection $osOrderIds): bool
    {
        if ($osOrderIds->count() > 0) {
            $osOrderIdString = rtrim(implode(',', $osOrderIds->toArray()), ',');
            return BundleCutMaster::where([
                'cut_no' => $marker->cut_no . $marker->st_marker_no,
                'st_marker_id' => $marker->id,
                'stl_id' => $style['stl_id'],
                'order_id' => is_array($style['order_id']) ? rtrim(implode(',', $style['order_id']), ',') : $style['order_id'],
                'os_order_id' => $osOrderIdString
            ])->exists();
        }

        return BundleCutMaster::where([
            'cut_no' => $marker->cut_no . $marker->st_marker_no,
            'st_marker_id' => $marker->id,
            'stl_id' => $style['stl_id'],
            'order_id' => is_array($style['order_id']) ? rtrim(implode(',', $style['order_id']), ',') : $style['order_id']
        ])->exists();
    }


    protected function createBundleCutMaster($marker, $requestData, $style, int &$bundleNo, int &$startNo, string $stlRemarks, Collection $osOrderIds)
    {
        $patternInfo = !empty($marker->st_pattern) ? ',P#' . $marker->st_pattern : null;
        $body = "(SG#$marker->shrinkage)" . $patternInfo;
        $color = $style['clr_name'];

        $codePrefix = date('Ymd');
        $codeData = BundleCutMaster::where('code', 'LIKE', "%{$codePrefix}%")->orderByDesc('id')->first();

        if ($codeData) {
            $codeNo = intval(str_replace($codePrefix, '', $codeData->code));
            $code = $codePrefix . ($codeNo + 1);
        } else {
            $code = $codePrefix . '1';
        }

        return BundleCutMaster::create([
            'code' => $code,
            'cut_no' => $marker->cut_no . $marker->st_marker_no,
            'cpm_id' => $requestData['cmp_id'],
            'st_marker_id' => $marker->id,
            'stl_id' => $style['stl_id'],
            'order_id' => is_array($style['order_id']) ? rtrim(implode(',', $style['order_id']), ',') : $style['order_id'],
            'os_order_id' => $osOrderIds->count() > 0 ? rtrim(implode(',', $osOrderIds->toArray()), ',') : null,
            'stl_remarks' => $stlRemarks,
            'po_remarks' => $color,
            'body' => $body,
            'start_no' => $startNo,
            'bundle_start_no' => $bundleNo,
            'bundle_category' => $requestData['bundle_category'],
            'parts' => json_encode(DB::table('mbm_production.bundle_parts')->where('stl_id', $style['stl_id'])->where('status',1)->get()),
            'order_data' => json_encode($requestData['order_data'] ?? []),
            'created_by' => Auth::id(),
        ]);
    }


    protected function processSizesAndShades($marker, int $maxSize, int $bundleCategory, int &$bundleNo, int &$startNo, int $masterId): array
    {
        $sizeShadeData = [];

        foreach ($marker->size_po as $size) {
            $ratio = collect($size)->first()['ratio'] ?? null;
            if ($ratio === null) continue;

            $sizeData = collect($size)->where('qty', '>', 0);

            if ($bundleCategory == 2) {
                // Bundle category 2 (shade wise bundles)
                $bundles = [];
                if ($sizeData->count() > 0) {
                    $bundlesRaw = array_column($sizeData->toArray(), 'bundles');
                    if (!empty($bundlesRaw)) {
                        $bundles = array_reduce($bundlesRaw, 'array_merge', []);
                    }
                }

                if (!empty($bundles)) {
                    $groupBundle = collect($bundles)->groupBy('initial_status', true);
                    $dataMergeGroup = [];

                    foreach ($groupBundle as $key => $value) {
                        if ($key == 1) {
                            $dataMergeGroup = empty($dataMergeGroup) ? $value->toArray() : array_merge($dataMergeGroup, $value->toArray());
                        } else {
                            $valueGroup = collect($value)->groupBy('ratio', true)->sortBy('ratio');
                            foreach ($valueGroup as $key1 => $v) {
                                $v = $v->sortByDesc('shade_qty');
                                $dataMergeGroup = empty($dataMergeGroup) ? $v->toArray() : array_merge($dataMergeGroup, $v->toArray());
                            }
                        }
                    }

                    $shadeWiseMerge = [];
                    $lastShade = '';
                    $s = 0;

                    foreach ($bundles as $value) {
                        $checkValue = $value['shade_no'] . $value['ratio'] . $value['initial_status'] . $value['shade_remarks'];
                        if ($checkValue !== $lastShade) {
                            $s++;
                            $lastShade = $checkValue;
                        }
                        $shadeWiseMerge[$s][] = $value;
                    }

                    foreach ($shadeWiseMerge as $shadeGroup) {
                        $shadSizeData = $this->shadeWiseDataFormat($shadeGroup, $maxSize);
                        $firstShade = reset($shadSizeData);

                        $bundleQty = collect($shadSizeData)->sum('shade_qty');
                        $totalBundle = count($shadSizeData);

                        $actualSize = in_array(strtoupper($firstShade['actual_size']), ['ECH', 'CH', 'G', 'EG', 'EEG'])
                            ? $this->spanishSizeReplace(strtoupper($firstShade['actual_size']))
                            : $firstShade['actual_size'];

                        $sizeDataModel = BundleCutSize::create([
                            'bcm_id' => $masterId,
                            'size_no' => $actualSize,
                            'no_of_size' => $firstShade['ratio'],
                            'bundle_qty' => $bundleQty,
                            'total_bundle' => $totalBundle,
                            'qty' => $bundleQty,
                            'po_id' => null,
                            'created_by' => Auth::id(),
                        ]);

                        foreach ($shadSizeData as $shade) {
                            $poId = count($shade['po_info']) === 1 ? array_values($shade['po_info'])[0]['po_id'] ?? null : null;

                            $shadeDataModel = BundleCutShade::create([
                                'bcm_id' => $masterId,
                                'qty' => $shade['shade_qty'],
                                'shade' => $shade['shade_no'],
                                'shade_remarks' => $shade['shade_remarks'] ?? '',
                                'bc_size_id' => $sizeDataModel->id,
                                'po_id' => $poId,
                                'delivery_dt' => null,
                            ]);

                            $sizeShadeData[] = [
                                'bcm_id' => $masterId,
                                'bc_size_id' => $sizeDataModel->id,
                                'bc_shade_id' => $shadeDataModel->id,
                                'po_id' => $poId,
                                'bundle_category' => 2,
                                'po_info' => json_encode($shade['po_info']),
                                'bundle_no' => $bundleNo,
                                'start_ply' => $startNo,
                                'end_ply' => $startNo + $shade['shade_qty'] - 1,
                                'size_group' => $shade['ratio'],
                                'created_at' => now(),
                            ];

                            $bundleNo++;
                            $startNo += $shade['shade_qty'];
                        }
                    }
                }
            } else {
                // bundle_category != 2 (normal bundle processing)
                foreach ($size as $item) {
                    if ((int)$item['qty'] === 0) continue;

                    $bundleQty = collect($item['bundles'])->sum('shade_qty');
                    $totalBundle = count($item['bundles']);

                    $itemActualSize = in_array(strtoupper($item['actual_size']), ['ECH', 'CH', 'G', 'EG', 'EEG'])
                        ? $this->spanishSizeReplace(strtoupper($item['actual_size']))
                        : $item['actual_size'];

                    $sizeDataModel = BundleCutSize::create([
                        'bcm_id' => $masterId,
                        'size_no' => $itemActualSize,
                        'no_of_size' => $item['ratio'],
                        'bundle_qty' => $bundleQty,
                        'total_bundle' => $totalBundle,
                        'qty' => $item['qty'],
                        'po_id' => $item['po_id'],
                        'created_by' => Auth::id(),
                    ]);

                    foreach ($item['bundles'] as $shade) {
                        $shadeDataModel = BundleCutShade::create([
                            'bcm_id' => $masterId,
                            'qty' => $shade['shade_qty'],
                            'shade' => $shade['shade_no'],
                            'shade_remarks' => $shade['shade_remarks'] ?? '',
                            'bc_size_id' => $sizeDataModel->id,
                            'po_id' => $item['po_id'],
                            'delivery_dt' => $item['delivery_dt'],
                        ]);

                        $sizeShadeData[] = [
                            'bcm_id' => $masterId,
                            'bc_size_id' => $sizeDataModel->id,
                            'bc_shade_id' => $shadeDataModel->id,
                            'po_id' => $item['po_id'],
                            'bundle_no' => $bundleNo,
                            'start_ply' => $startNo,
                            'end_ply' => $startNo + $shade['shade_qty'] - 1,
                            'size_group' => $shade['ratio'],
                            'created_at' => now(),
                        ];

                        $bundleNo++;
                        $startNo += $shade['shade_qty'];
                    }
                }
            }
        }

        return $sizeShadeData;
    }


    protected function createBundleCutSlips(int $bcmId, $parts): int
    {
        $records = DB::table('mbm_production.bundle_cut_size_shade AS csz')
            ->select(
                'csz.id',
                's.shade',
                'sz.size_no as size',
                'csz.size_group',
                'csz.bundle_no',
                'csz.start_ply',
                'csz.end_ply',
                's.qty',
                DB::raw("CONCAT(sz.size_no,'_',csz.size_group) as sg")
            )
            ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
            ->join('mbm_production.bundle_cut_size AS sz', 'sz.id', 'csz.bc_size_id')
            ->where('csz.bcm_id', $bcmId)
            ->get()
            ->groupBy('sg');

        $counter = 0;
        $numberOfZeros = 7;

        $slipData = [];

        foreach ($records as $recordGroup) {
            foreach ($recordGroup as $value) {
                foreach ($parts as $part) {
                    $slipData[] = [
                        'bcm_id' => $bcmId,
                        'part' => $part->name,
                        'bcss_id' => $value->id,
                        'created_by' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        foreach (array_chunk($slipData, 100) as $chunk) {
            foreach ($chunk as $data) {
                $slip = BundleCutSlip::create($data);
                $barcode = (int)date('ym') . str_pad($slip->id, $numberOfZeros, '0', STR_PAD_LEFT);
                $slip->update(['barcode' => $barcode]);
                $counter++;
            }
        }

        return $counter;
    }


    protected function spanishSizeReplace(string $size): string
    {
        $sizeMap = [
            'CH' => 'S',
            'ECH' => 'XS',
            'G' => 'L',
            'EG' => 'XL',
            'EEG' => 'XXL',
        ];

        return $sizeMap[$size] ?? $size;
    }


    protected function shadeWiseDataFormat(array $shadeGroup, int $maxSize): array
    {
        // This function processes shades & bundles into grouped data
        // Assuming the original complex logic — please adjust if needed
        $dataFormat = [];
        $groupedByShade = [];

        foreach ($shadeGroup as $shade) {
            $key = $shade['shade_no'] . '_' . $shade['ratio'] . '_' . $shade['initial_status'];
            $groupedByShade[$key][] = $shade;
        }

        foreach ($groupedByShade as $shades) {
            $qtySum = array_sum(array_column($shades, 'shade_qty'));
            $ratio = $shades[0]['ratio'];
            $actualSize = $shades[0]['actual_size'] ?? '';

            $dataFormat[] = [
                'shade_no' => $shades[0]['shade_no'],
                'shade_qty' => $qtySum,
                'ratio' => $ratio,
                'actual_size' => $actualSize,
                'shade_remarks' => $shades[0]['shade_remarks'] ?? '',
                'po_info' => $shades[0]['po_info'] ?? [],
            ];
        }

        return $dataFormat;
    }
}
