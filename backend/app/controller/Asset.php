<?php
namespace app\controller;

use app\service\AssetService;
use think\Request;

class Asset extends Base
{
    protected $assetService;

    public function __construct(AssetService $assetService)
    {
        $this->assetService = $assetService;
    }

    public function list(Request $request)
    {
        $params = $request->param();
        $list = $this->assetService->list($params);
        
        // Return standard table format if needed, or just data
        // LayUI table expects: {code: 0, msg: "", count: 1000, data: []}
        return json([
            'code' => 0,
            'msg' => '',
            'count' => $list->total(),
            'data' => $list->items()
        ]);
    }

    public function save(Request $request)
    {
        $data = $request->param();
        try {
            if (empty($data['id'])) {
                $this->assetService->add($data);
            } else {
                $this->assetService->edit($data['id'], $data);
            }
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        $id = $request->param('id');
        try {
            $this->assetService->delete($id);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function assign(Request $request)
    {
        $assetId = $request->param('asset_id');
        $userId = $request->param('user_id');
        try {
            $this->assetService->assign($assetId, $userId);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function borrow(Request $request)
    {
        $assetId = $request->param('asset_id');
        $userId = $request->param('user_id'); // Who borrows logic often implies curret user or selected user
        $returnTime = $request->param('expect_return_time');
        $remark = $request->param('remark', '');
        
        try {
            $this->assetService->borrow($assetId, $userId, $returnTime, $remark);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function returnAsset(Request $request)
    {
        $assetId = $request->param('asset_id');
        $remark = $request->param('remark', '');
        try {
            $this->assetService->returnAsset($assetId, $remark);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function recover(Request $request)
    {
        $assetId = $request->param('asset_id');
        try {
            $this->assetService->recover($assetId);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
    public function myList(Request $request)
    {
        $params = $request->param();
        $params['user_id'] = session('user_id'); // Force user_id
        $list = $this->assetService->list($params);
        return json([
            'code' => 0,
            'msg' => '',
            'count' => $list->total(),
            'data' => $list->items()
        ]);
    }
}
