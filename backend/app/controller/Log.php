<?php
namespace app\controller;

use app\service\OperationLogService;
use think\Request;

class Log extends Base
{
    protected $logService;

    public function __construct(OperationLogService $logService)
    {
        $this->logService = $logService;
    }

    public function list(Request $request)
    {
        $params = $request->param();
        $list = $this->logService->list($params);
        return json([
            'code' => 0,
            'msg' => '',
            'count' => $list->total(),
            'data' => $list->items()
        ]);
    }
}
