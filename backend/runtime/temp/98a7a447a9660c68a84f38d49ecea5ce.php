<?php /*a:1:{s:35:"/var/www/html/view/login/index.html";i:1769828757;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>登录 - 资产管理系统</title>
    <link rel="stylesheet" href="/static/layui/css/layui.css">
    <link rel="stylesheet" href="/static/css/modern.css">
</head>
<body class="modern-login-bg">
    <div class="modern-login-box">
        <div class="modern-login-header">
            <h2>AMS 资产管理系统</h2>
            <p>基于 ThinkPHP + LayUI 的企业级资产管理平台</p>
        </div>
        <form class="layui-form">
            <div class="layui-form-item">
                <div class="layui-input-wrap">
                    <input type="text" name="username" value="admin" required lay-verify="required" placeholder="请输入用户名" class="layui-input" style="color: #000; background: #fff;">
                </div>
            </div>
            <div class="layui-form-item">
                <div class="layui-input-wrap">
                    <input type="password" name="password" value="123456" required lay-verify="required" placeholder="请输入密码" class="layui-input" style="color: #000; background: #fff;">
                </div>
            </div>
            <div class="layui-form-item" style="margin-top: 30px;">
                <button class="layui-btn layui-btn-fluid login-btn" lay-submit lay-filter="login" style="background: linear-gradient(135deg, #1890ff 0%, #36cfc9 100%); border: none; box-shadow: 0 4px 15px rgba(24,144,255,0.3);">立即登录</button>
            </div>
            <div style="text-align: center; color: #999; font-size: 12px; margin-top: 20px;">
                © 2026 Asset Management System
            </div>
        </form>
    </div>
    <style>
        .modern-login-bg {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .modern-login-box {
            width: 380px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .modern-login-header {
            text-align: center;
            margin-bottom: 35px;
        }
        .modern-login-header h2 {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        .modern-login-header p {
            color: #888;
            font-size: 14px;
        }
        .layui-input:focus {
            border-color: #1890ff !important;
            background: #fff !important;
            box-shadow: 0 0 0 3px rgba(24,144,255,0.1);
        }
    </style>
    <script src="/static/layui/layui.js"></script>
    <script>
        layui.use(['form', 'layer'], function(){
            var form = layui.form;
            var layer = layui.layer;
            var $ = layui.$;

            // Login
            form.on('submit(login)', function(data){
                var loadIndex = layer.load(2);
                $.ajax({
                    url: '/api/login',
                    type: 'POST',
                    data: data.field,
                    success: function(res){
                        layer.close(loadIndex);
                        if(res.code === 0){
                            layer.msg('登录成功', {icon: 1, time: 1000}, function(){
                                window.location.href = '/';
                            });
                        } else {
                            layer.msg(res.msg || '登录失败', {icon: 2});
                        }
                    },
                    error: function(err){
                        layer.close(loadIndex);
                        layer.msg('系统错误: ' + (err.responseJSON ? err.responseJSON.msg : '未知错误'), {icon: 2});
                    }
                });
                return false;
            });
        });
    </script>
</body>
</html>
