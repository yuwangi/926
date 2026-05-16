<?php
namespace app\controller;

use app\service\BaseDataService;
use think\Request;

class BaseData extends Base
{
    protected $service;

    public function __construct(BaseDataService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request) 
    {
        $category = $request->param('category');
        return view('base_data/index', ['category' => $category]);
    }

    public function list(Request $request)
    {
        $category = $request->param('category');
        try {
            $list = $this->service->list($category);
            return json([
                'code' => 0,
                'msg' => '',
                'count' => count($list),
                'data' => $list
            ]);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function save(Request $request)
    {
        $category = $request->param('category');
        $data = $request->param();
        unset($data['category']); // separate meta param from model data
        
        try {
            $this->service->save($category, $data);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        $category = $request->param('category');
        $id = $request->param('id');
        try {
            $this->service->delete($category, $id);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
