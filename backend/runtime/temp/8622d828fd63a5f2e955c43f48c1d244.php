<?php /*a:3:{s:36:"/var/www/html/view/user/profile.html";i:1769767884;s:37:"/var/www/html/view/layout/layout.html";i:1769786515;s:35:"/var/www/html/view/layout/menu.html";i:1769767877;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>资产管理系统</title>
    <link rel="stylesheet" href="/static/layui/css/layui.css">
    <link rel="stylesheet" href="/static/css/modern.css">
    <style>
        .layui-layout-admin .layui-logo { background-color: #20222A; color: white; font-weight: bold; }
    </style>
</head>
<body class="layui-layout-body">
    <div class="layui-layout layui-layout-admin">
        <!-- Header -->
        <div class="layui-header">
            <div class="layui-logo">资产管理系统</div>
            <ul class="layui-nav layui-layout-right">
                <li class="layui-nav-item">
                    <a href="javascript:;">
                        <img src="//t.cn/RCzsdCq" class="layui-nav-img">
                        <?php echo session('user.realname'); ?>
                    </a>
                    <dl class="layui-nav-child">
                        <dd><a href="/user/profile">个人信息</a></dd>
                        <dd><a href="/logout">退出登录</a></dd>
                    </dl>
                </li>
            </ul>
        </div>
        
        <!-- Sidebar -->
        <div class="layui-side layui-bg-black">
            <div class="layui-side-scroll">
                <ul class="layui-nav layui-nav-tree">
    <li class="layui-nav-item layui-nav-itemed">
        <a href="/">
            <i class="layui-icon layui-icon-console" style="margin-right: 5px;"></i>
            仪表盘
        </a>
    </li>
    <li class="layui-nav-item layui-nav-itemed">
        <a href="javascript:;">
            <i class="layui-icon layui-icon-component" style="margin-right: 5px;"></i>
            资产管理
        </a>
        <dl class="layui-nav-child">
            <dd><a href="/asset/list">资产列表</a></dd>
            <dd><a href="/asset/add">新增资产</a></dd>
        </dl>
    </li>
    <li class="layui-nav-item">
        <a href="javascript:;">
            <i class="layui-icon layui-icon-set" style="margin-right: 5px;"></i>
            基础数据
        </a>
        <dl class="layui-nav-child">
            <dd><a href="/base/type">资产类型</a></dd>
            <dd><a href="/base/brand">资产品牌</a></dd>
            <dd><a href="/base/location">资产位置</a></dd>
            <dd><a href="/base/status">资产状态</a></dd>
        </dl>
    </li>
    <li class="layui-nav-item">
        <a href="javascript:;">
            <i class="layui-icon layui-icon-username" style="margin-right: 5px;"></i>
            个人中心
        </a>
        <dl class="layui-nav-child">
            <dd><a href="/user/my-assets">我的资产</a></dd>
            <dd><a href="/user/profile">个人信息</a></dd>
        </dl>
    </li>
    <li class="layui-nav-item">
        <a href="javascript:;">
            <i class="layui-icon layui-icon-user" style="margin-right: 5px;"></i>
            组织权限
        </a>
        <dl class="layui-nav-child">
            <dd><a href="/user/list">用户管理</a></dd>
            <dd><a href="/department/list">部门管理</a></dd>
            <dd><a href="/role/list">角色管理</a></dd>
        </dl>
    </li>
    <li class="layui-nav-item">
        <a href="javascript:;">
            <i class="layui-icon layui-icon-set-fill" style="margin-right: 5px;"></i>
            系统管理
        </a>
        <dl class="layui-nav-child">
            <dd><a href="/system/config">系统配置</a></dd>
            <dd><a href="/system/log">操作日志</a></dd>
        </dl>
    </li>
</ul>

            </div>
        </div>
        
        <!-- Body -->
        <div class="layui-body" style="padding: 15px;">
            
<div class="layui-card">
    <div class="layui-card-header">个人信息</div>
    <div class="layui-card-body">
        <form class="layui-form" lay-filter="profileForm" style="padding: 20px; max-width: 500px;">
            <div class="layui-form-item">
                <label class="layui-form-label">账号</label>
                <div class="layui-input-block">
                    <input type="text" name="username" readonly class="layui-input layui-disabled">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">姓名</label>
                <div class="layui-input-block">
                    <input type="text" name="realname" required lay-verify="required" placeholder="请输入姓名" class="layui-input">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">手机号</label>
                <div class="layui-input-block">
                    <input type="text" name="mobile" placeholder="请输入手机号" class="layui-input">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">邮箱</label>
                <div class="layui-input-block">
                    <input type="text" name="email" placeholder="请输入邮箱" class="layui-input">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">修改密码</label>
                <div class="layui-input-block">
                    <input type="password" name="password" placeholder="留空则不修改" class="layui-input">
                </div>
            </div>
            
            <div class="layui-form-item">
                <div class="layui-input-block">
                    <button class="layui-btn" lay-submit lay-filter="save">保存修改</button>
                    <button type="reset" class="layui-btn layui-btn-primary">重置</button>
                </div>
            </div>
        </form>
    </div>
</div>

        </div>
    </div>
    
    <script src="/static/layui/layui.js"></script>
    <script src="/static/echarts/echarts.min.js"></script>
    <script>
        layui.use(['element', 'layer'], function(){
            var element = layui.element;
            var layer = layui.layer;
            var $ = layui.$;
            
            // Auto highlight menu based on current URL
            var path = window.location.pathname;
            // Handle root path
            if (path === '/' || path === '/dashboard') {
                path = '/';
            }
            
            // Remove all active classes first
            $('.layui-nav-item').removeClass('layui-nav-itemed');
            $('.layui-this').removeClass('layui-this');
            
            // Find the link that matches the path
            $('.layui-nav a').each(function(){
                var href = $(this).attr('href');
                if(href === path){
                    $(this).parent().addClass('layui-this');
                    $(this).closest('.layui-nav-item').addClass('layui-nav-itemed');
                    return false; // break loop
                }
            });
        });
    </script>
    
<script>
layui.use(['form', 'layer'], function(){
    var form = layui.form;
    var layer = layui.layer;
    var $ = layui.$;
    
    // Load profile
    $.get('/api/user/profile', function(res){
        if(res.code === 0){
            form.val('profileForm', res.data);
        }
    });
    
    form.on('submit(save)', function(data){
        $.post('/api/user/update-profile', data.field, function(res){
            if(res.code === 0){
                layer.msg('修改成功', {icon: 1});
            } else {
                layer.msg(res.msg, {icon: 2});
            }
        });
        return false;
    });
});
</script>

</body>
</html>
