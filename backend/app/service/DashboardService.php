<?php
namespace app\service;

use app\model\AssetMain;
use think\facade\Db;

class DashboardService
{
    public function getDeptStats()
    {
        return Db::name('main')
            ->alias('a')
            ->join('asset_department d', 'a.department_id = d.id')
            ->field('d.dept_name as name, count(*) as value')
            ->group('a.department_id')
            ->select();
    }

    public function getStatusStats()
    {
        return Db::name('main')
            ->alias('a')
            ->join('asset_status s', 'a.status_id = s.id')
            ->field('s.status_name as name, count(*) as value')
            ->group('a.status_id')
            ->select();
    }

    public function getTypeStats()
    {
        return Db::name('main')
            ->alias('a')
            ->join('asset_type t', 'a.type_id = t.id')
            ->field('t.type_name as name, count(*) as value')
            ->group('a.type_id')
            ->select();
    }

    public function getAssetTrend()
    {
        // Last 30 days trend
        $endDate = date('Y-m-d');
        $startDate = date('Y-m-d', strtotime('-29 days'));
        
        $data = Db::name('main')
            ->field("DATE_FORMAT(create_time, '%Y-%m-%d') as date, count(*) as count")
            ->whereBetweenTime('create_time', $startDate . ' 00:00:00', $endDate . ' 23:59:59')
            ->group("DATE_FORMAT(create_time, '%Y-%m-%d')")
            ->select();
            
        // Fill missing dates
        $result = [];
        $map = array_column($data->toArray(), 'count', 'date');
        
        for ($i = 0; $i < 30; $i++) {
            $d = date('Y-m-d', strtotime("$startDate +$i days"));
            $result[] = [
                'date' => $d,
                'count' => $map[$d] ?? 0
            ];
        }
        
        return $result;
    }
}
