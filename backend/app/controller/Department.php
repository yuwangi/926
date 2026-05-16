<?php
namespace app\controller;

use app\service\DepartmentService;
use think\Request;

class Department extends Base
{
    protected $deptService;

    public function __construct(DepartmentService $deptService)
    {
        $this->deptService = $deptService;
    }

    public function list()
    {
        $list = $this->deptService->list();
        return json([
            'code' => 0,
            'msg' => '',
            'data' => $list
        ]);
    }

    public function save(Request $request)
    {
        $data = $request->param();
        try {
            if (empty($data['id'])) {
                $this->deptService->add($data);
            } else {
                $this->deptService->edit($data['id'], $data);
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
            $this->deptService->delete($id);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
