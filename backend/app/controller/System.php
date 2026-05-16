<?php
namespace app\controller;

use app\service\SystemConfigService;
use think\Request;

class System extends Base
{
    protected $configService;

    public function __construct(SystemConfigService $configService)
    {
        $this->configService = $configService;
    }

    public function config()
    {
        // Get all configs to render view
        $list = $this->configService->getAll();
        // But frontend expects view? Or data?
        // Usually render view with data.
        // If this is API, return JSON list.
        // If this is view controller, return view.
        // Let's make this API return list. And a view method separately?
        // Or view assigns data.
        return $this->success($list);
    }

    public function saveConfig(Request $request)
    {
        $data = $request->param();
        try {
            $this->configService->save($data);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
