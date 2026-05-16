<?php
namespace app\controller;

use app\service\RoleService;
use think\Request;

class Role extends Base
{
    protected $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    public function list()
    {
        $data = $this->roleService->list();
        return json([
            'code' => 0,
            'msg' => '',
            'count' => count($data),
            'data' => $data
        ]);
    }

    public function save(Request $request)
    {
        $data = $request->param();
        try {
            $this->roleService->save($data);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        $id = $request->param('id');
        try {
            $this->roleService->delete($id);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
    
    public function getPermissions()
    {
        $data = $this->roleService->getPermissions();
        return $this->success($data); // Used for tree render
    }
    
    public function getRolePermissions(Request $request)
    {
        $roleId = $request->param('role_id');
        $data = $this->roleService->getRolePermissions($roleId);
        return $this->success($data); // Array of IDs
    }
    
    public function savePerms(Request $request)
    {
        $roleId = $request->param('role_id');
        $permissionIds = $request->param('permission_ids/a', []); // /a force array
        try {
            $this->roleService->saveRolePermissions($roleId, $permissionIds);
            return $this->success();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
