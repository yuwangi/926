<?php
namespace app\controller;

use app\service\UserService;
use think\Request;

class User extends Base
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function list(Request $request)
    {
        $params = $request->param();
        $list = $this->userService->list($params);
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
                $this->userService->add($data);
            } else {
                $this->userService->edit($data['id'], $data);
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
            $this->userService->delete($id);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
    public function profile()
    {
        $userId = session('user_id');
        $data = $this->userService->getProfile($userId);
        return $this->success($data);
    }
    
    public function updateProfile(Request $request)
    {
        $userId = session('user_id');
        $data = $request->param();
        try {
            $this->userService->updateProfile($userId, $data);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
