<?php
namespace app\service;

use app\model\Role;
use app\model\Permission;
use app\model\RolePermission;
use app\exception\BusinessException;
use think\facade\Db;

class RoleService
{
    public function list()
    {
        return Role::order('create_time', 'desc')->select();
    }
    
    public function save(array $data)
    {
        if (empty($data['id'])) {
            if (Role::where('role_code', $data['role_code'])->find()) {
                throw new BusinessException('角色代码已存在');
            }
            return Role::create($data);
        } else {
            $role = Role::find($data['id']);
            if (!$role) {
                throw new BusinessException('角色不存在', 404);
            }
            $role->save($data);
            return $role;
        }
    }
    
    public function delete(int $id)
    {
        $role = Role::find($id);
        if (!$role) {
            throw new BusinessException('角色不存在', 404);
        }
        // Check if used by users?
        // if ($role->users()->count() > 0) throw ...
        
        $role->delete();
        // Delete permissions
        RolePermission::where('role_id', $id)->delete();
        return true;
    }
    
    public function getPermissions()
    {
        $list = Permission::order('sort', 'asc')->select()->toArray();
        return $this->buildTree($list);
    }
    
    protected function buildTree($list, $pid = 0)
    {
        $tree = [];
        foreach ($list as $item) {
            if ($item['parent_id'] == $pid) {
                $children = $this->buildTree($list, $item['id']);
                if (!empty($children)) {
                    $item['children'] = $children;
                }
                // LayUI tree needs title, id, children, spread
                $item['title'] = $item['permission_name'];
                $item['spread'] = true;
                $tree[] = $item;
            }
        }
        return $tree;
    }
    
    public function getRolePermissions(int $roleId)
    {
        return RolePermission::where('role_id', $roleId)->column('permission_id');
    }
    
    public function saveRolePermissions(int $roleId, array $permissionIds)
    {
        Db::startTrans();
        try {
            RolePermission::where('role_id', $roleId)->delete();
            $list = [];
            foreach ($permissionIds as $pid) {
                $list[] = ['role_id' => $roleId, 'permission_id' => $pid];
            }
            if (!empty($list)) {
                $model = new RolePermission();
                $model->saveAll($list);
            }
            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            throw $e;
        }
    }
}
