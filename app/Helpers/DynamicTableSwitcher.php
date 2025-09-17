<?php

namespace App\Helpers;

use Modules\BarcodeScan\App\Repositories\BarcodeRepository;
use Modules\BarcodeScan\App\Repositories\BarcodeRepositoryExtended;
use Modules\CheckScan\App\Repositories\CheckScanRepositoryExtended;
use Illuminate\Support\Facades\App;

class DynamicTableSwitcher
{
    public static function getBarcodeRepository()
    {
        if (env('BARCODE_DYNAMIC_TABLE', false)) {
            return new BarcodeRepositoryExtended();
        }
        return App::make(BarcodeRepository::class);
    }

    public static function getCheckScanRepository()
    {
        if (env('CHECKSCAN_DYNAMIC_TABLE', false)) {
            return new CheckScanRepositoryExtended();
        }
        // Nếu có CheckScanRepository gốc thì return App::make(CheckScanRepository::class);
        // Nếu không có thì return null hoặc throw exception
        return null;
    }
}
