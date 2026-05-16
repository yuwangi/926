<?php
namespace app\controller;

use app\service\DashboardService;

class Dashboard extends Base
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function deptStats()
    {
        $data = $this->dashboardService->getDeptStats();
        return $this->success($data);
    }

    public function statusStats()
    {
        $data = $this->dashboardService->getStatusStats();
        return $this->success($data);
    }

    public function typeStats()
    {
        $data = $this->dashboardService->getTypeStats();
        return $this->success($data);
    }

    public function trend()
    {
        $data = $this->dashboardService->getAssetTrend();
        return $this->success($data);
    }
}
