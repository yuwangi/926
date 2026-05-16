<?php
namespace app\service;

use app\model\User;
use app\exception\BusinessException;

class AuthService
{
    public function login(string $username, string $password)
    {
        $user = User::with(['role.permissions'])->where('username', $username)->find();
        if (!$user) {
            throw new BusinessException('用户不存在', 404);
        }
        
        // Simple MD5 match for now as per init data
        if ($user->password !== md5($password)) {
            throw new BusinessException('密码错误', 401);
        }
        
        if ($user->status != 1) {
            throw new BusinessException('账号已禁用', 403);
        }
        
        // Set session
        session('user_id', $user->id);
        session('user', $user);
        
        return $user;
    }
}
