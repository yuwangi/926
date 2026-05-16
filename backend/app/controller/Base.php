<?php
namespace app\controller;

use think\App;

/**
 * 控制器基础类
 */
abstract class Base
{
    /**
     * Request实例
     * @var \think\Request
     */
    protected $request;

    /**
     * 应用实例
     * @var \think\App
     */
    protected $app;

    /**
     * 构造方法
     * @access public
     * @param  App  $app  应用对象
     */
    public function __construct(App $app)
    {
        $this->app     = $app;
        $this->request = $this->app->request;
    }

    /**
     * 成功响应
     * @param mixed $data 数据
     * @param string $msg 消息
     * @param int $code 状态码
     * @return \think\response\Json
     */
    protected function success($data = [], $msg = '操作成功', $code = 0)
    {
        return json([
            'code' => $code,
            'msg'  => $msg,
            'data' => $data
        ]);
    }

    /**
     * 失败响应
     * @param string $msg 消息
     * @param int $code 状态码
     * @param mixed $data 数据
     * @return \think\response\Json
     */
    protected function error($msg = '操作失败', $code = 1, $data = [])
    {
        return json([
            'code' => $code,
            'msg'  => $msg,
            'data' => $data
        ]);
    }
}
