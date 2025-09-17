<?php

namespace Modules\CheckScan\App\Repositories;

use App\Helpers\DynamicTableHelper;
use Illuminate\Support\Facades\DB;
use Modules\CheckScan\App\Models\CheckScan;

class CheckScanRepositoryExtended
{
    /**
     * Lấy tất cả bản ghi check_scans tháng hiện tại
     */
    public function all()
    {
        $table = DynamicTableHelper::getMonthlyTableName('check_scans');
        $this->ensureMonthlyTableExists($table);
        return DB::table($table)->get();
    }

    /**
     * Tìm một bản ghi theo id trong bảng tháng hiện tại
     */
    public function find($id)
    {
        $table = DynamicTableHelper::getMonthlyTableName('check_scans');
        $this->ensureMonthlyTableExists($table);
        return DB::table($table)->find($id);
    }

    /**
     * Thống kê check_scans theo model, line_id, result trong bảng tháng hiện tại
     */
    public function statistics()
    {
        $table = DynamicTableHelper::getMonthlyTableName('check_scans');
        $this->ensureMonthlyTableExists($table);
        return DB::table($table)
            ->select('model', 'line_id', 'result', DB::raw('count(id) as count'))
            ->groupBy('line_id', 'result', 'model')
            ->get();
    }
    /**
     * Ghi dữ liệu vào bảng động theo tháng, tự động tạo bảng nếu chưa có
     * @param array $data
     * @return mixed
     */
    public function createMonthly(array $data)
    {
        $table = DynamicTableHelper::getMonthlyTableName('check_scans');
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
                $schema->getConnection()->getSchemaBuilder()->table('check_scans', function ($t) use ($tableDef) {
                    foreach ($t->getColumns() as $column) {
                        $tableDef->addColumn($column->getType()->getName(), $column->getName(), (array) $column->toArray());
                    }
                });
            });
        }
    }
}
