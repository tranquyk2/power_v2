<?php

namespace Modules\BarcodeScan\App\Repositories;

use App\Helpers\DynamicTableHelper;
use Illuminate\Support\Facades\DB;
use Modules\BarcodeScan\App\Models\Barcode;

class BarcodeRepositoryExtended
{
    /**
     * Lấy tất cả bản ghi barcode tháng hiện tại
     */
    public function all()
    {
        $table = DynamicTableHelper::getMonthlyTableName('barcodes');
        $this->ensureMonthlyTableExists($table);
        return DB::table($table)->get();
    }

    /**
     * Tìm một bản ghi theo id trong bảng tháng hiện tại
     */
    public function find($id)
    {
        $table = DynamicTableHelper::getMonthlyTableName('barcodes');
        $this->ensureMonthlyTableExists($table);
        return DB::table($table)->find($id);
    }

    /**
     * Thống kê barcode theo model_id, line_id, type_id trong bảng tháng hiện tại
     */
    public function statistics()
    {
        $table = DynamicTableHelper::getMonthlyTableName('barcodes');
        $this->ensureMonthlyTableExists($table);
        return DB::table($table)
            ->select('model_id', 'line_id', 'type_id', DB::raw('count(id) as count'))
            ->groupBy('line_id', 'type_id', 'model_id')
            ->get();
    }
    /**
     * Ghi dữ liệu vào bảng động theo tháng, tự động tạo bảng nếu chưa có
     * @param array $data
     * @return mixed
     */
    public function createMonthly(array $data)
    {
        $table = DynamicTableHelper::getMonthlyTableName('barcodes');
        $this->ensureMonthlyTableExists($table);
        return DB::table($table)->insert($data);
    }

    /**
     * Tạo bảng động nếu chưa tồn tại
     * @param string $table
     */
    protected function ensureMonthlyTableExists($table)
    {
        if (!DB::getSchemaBuilder()->hasTable($table)) {
            // Lấy cấu trúc bảng gốc
            $schema = DB::getSchemaBuilder();
            $schema->create($table, function ($tableDef) use ($schema) {
                $schema->getConnection()->getSchemaBuilder()->table('barcodes', function ($t) use ($tableDef) {
                    foreach ($t->getColumns() as $column) {
                        $tableDef->addColumn($column->getType()->getName(), $column->getName(), (array) $column->toArray());
                    }
                });
            });
        }
    }
}
