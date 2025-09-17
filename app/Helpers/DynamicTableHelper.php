<?php


namespace App\Helpers;

use \Carbon\Carbon;

class DynamicTableHelper
{
    /**
     * Lấy tên bảng động theo tháng hiện tại
     * @param string $baseTableName Tên bảng gốc (vd: barcodes, check_scans)
     * @param mixed $date
     * @return string
     */
    public static function getMonthlyTableName(string $baseTableName, $date = null): string
    {
        $date = $date ?: \Carbon\Carbon::now();
        return $baseTableName . '_' . $date->format('Ym');
    }
}
