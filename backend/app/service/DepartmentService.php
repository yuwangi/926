<?php
namespace app\service;

use app\model\Department;
use app\exception\BusinessException;

class DepartmentService
{
    public function list()
    {
        // Return tree structure if needed, or flat list
        return Department::order('sort', 'asc')->select();
    }
    
    public function add(array $data)
    {
        return Department::create($data);
    }
    
    public function edit(int $id, array $data)
    {
        $dept = Department::find($id);
        if (!$dept) {
            throw new BusinessException('部门不存在', 404);
        }
        $dept->save($data);
        return $dept;
    }
    
    public function delete(int $id)
    {
        $dept = Department::find($id);
        if (!$dept) {
            throw new BusinessException('部门不存在', 404);
        }
        if ($dept->children()->count() > 0) {
            throw new BusinessException('存在子部门，无法删除');
        }
        // Check if users exist in department
        // ...
        return $dept->delete();
    }
}
