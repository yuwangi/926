<?php
namespace app\controller;

use app\service\AuthService;
use think\Request;

class Auth extends Base
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(Request $request)
    {
        $username = $request->param('username');
        $password = $request->param('password');
        
        if (empty($username) || empty($password)) {
            return $this->error('用户名或密码不能为空');
        }

        try {
            $user = $this->authService->login($username, $password);
            return $this->success($user, '登录成功');
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), $e->getCode());
        }
    }

    public function logout()
    {
        session(null);
        return redirect('/login');
    }
}
