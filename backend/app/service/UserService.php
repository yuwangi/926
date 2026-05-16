<?php
namespace app\service;

use app\model\User;
use app\exception\BusinessException;

class UserService
{
    public function list(array $params)
    {
        $limit = $params['limit'] ?? 10;
        $query = User::with(['department', 'role']);
        
        if (!empty($params['username'])) {
            $query->where('username', 'like', '%' . $params['username'] . '%');
        }
        if (!empty($params['realname'])) {
            $query->where('realname', 'like', '%' . $params['realname'] . '%');
        }
        
        return $query->order('create_time', 'desc')->paginate($limit);
    }
    
    public function add(array $data)
    {
        if (User::where('username', $data['username'])->find()) {
            throw new BusinessException('用户名已存在');
        }
        $data['password'] = md5($data['password'] ?? '123456');
        return User::create($data);
    }
    
    public function edit(int $id, array $data)
    {
        $user = User::find($id);
        if (!$user) {
            throw new BusinessException('用户不存在', 404);
        }
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = md5($data['password']);
        } else {
            unset($data['password']);
        }
        unset($data['username']); // Prevent username change
        $user->save($data);
        return $user;
    }
    
    public function delete(int $id)
    {
        $user = User::find($id);
        if (!$user) {
            throw new BusinessException('用户不存在', 404);
        }
        if ($user->username == 'admin') {
             throw new BusinessException('超级管理员不可删除');
        }
        return $user->delete();
    }
    public function getProfile(int $id)
    {
        return User::with(['department', 'role'])->find($id);
    }
    
    public function updateProfile(int $id, array $data)
    {
        $user = User::find($id);
        if (!$user) {
            throw new BusinessException('用户不存在', 404);
        }
        
        $updateData = [];
        if (!empty($data['password'])) {
            $updateData['password'] = md5($data['password']);
        }
        if (isset($data['realname'])) $updateData['realname'] = $data['realname'];
        if (isset($data['mobile'])) $updateData['mobile'] = $data['mobile'];
        if (isset($data['email'])) $updateData['email'] = $data['email'];
        
        $user->save($updateData);
        return true;
    }
}
