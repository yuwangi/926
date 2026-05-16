<?php /*a:3:{s:34:"/var/www/html/view/user/index.html";i:1769766303;s:37:"/var/www/html/view/layout/layout.html";i:1769786515;s:35:"/var/www/html/view/layout/menu.html";i:1769767877;}*/ ?>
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
    <div class="layui-card-header">用户管理</div>
    <div class="layui-card-body">
        <div style="padding-bottom: 10px;">
            <button class="layui-btn layui-btn-sm" id="btnAdd">新增用户</button>
        </div>
        <table id="userTable" lay-filter="userTable"></table>
        
        <script type="text/html" id="barDemo">
            <a class="layui-btn layui-btn-xs" lay-event="edit">编辑</a>
            <a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="del">删除</a>
            <a class="layui-btn layui-btn-primary layui-btn-xs" lay-event="resetPwd">重置密码</a>
        </script>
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
layui.use(['table', 'form', 'layer'], function(){
    var table = layui.table;
    var form = layui.form;
    var layer = layui.layer;
    var $ = layui.$;
    
    table.render({
        elem: '#userTable',
        url: '/api/user/list',
        page: true,
        cols: [[
            {field: 'id', title: 'ID', width: 80, sort: true},
            {field: 'username', title: '用户名', width: 120},
            {field: 'realname', title: '姓名', width: 120},
            {field: 'department', title: '部门', width: 150, templet: function(d){ return d.department ? d.department.dept_name : ''; }},
            {field: 'role', title: '角色', width: 120, templet: function(d){ return d.role ? d.role.role_name : ''; }},
            {field: 'mobile', title: '手机号', width: 120},
            {field: 'create_time', title: '创建时间', width: 160},
            {fixed: 'right', title: '操作', width: 220, toolbar: '#barDemo'}
        ]]
    });
    
    $('#btnAdd').on('click', function(){
        openForm();
    });
    
    table.on('tool(userTable)', function(obj){
        var data = obj.data;
        if(obj.event === 'del'){
            layer.confirm('确定删除该用户吗?', function(index){
                $.post('/api/user/delete', {id: data.id}, function(res){
                    if(res.code === 0){
                        layer.msg('删除成功');
                        obj.del();
                    } else {
                        layer.msg(res.msg, {icon: 2});
                    }
                });
                layer.close(index);
            });
        } else if(obj.event === 'edit'){
            openForm(data);
        } else if(obj.event === 'resetPwd'){
            layer.confirm('确定重置密码为默认密码吗?', function(index){
                // Implement reset logic in backend if needed or use save with password
                // For now, prompt new password or assume default
                layer.msg('功能待实现'); 
            });
        }
    });

    function openForm(data){
        layer.open({
            type: 2, // Use iframe for complex form or create simplified template form?
            // User form is a bit complex (select dept, role). 
            // I'll use a template approach similar to others for consistency if possible, 
            // but fetching dept/role lists is needed.
            // Simplified: Just use iframe to /user/add if I create that view, or template + ajax load options.
            // Let's use template + ajax load options.
            title: (data ? '编辑' : '新增') + '用户',
            area: ['600px', '500px'],
            content: $('#formTpl').html(),
            success: function(layero, index){
                // Load Depts and Roles
                $.get('/api/common/departments', function(res){
                    // Render dept select options
                    var opts = '<option value="">请选择部门</option>';
                    layui.each(res.data, function(i, item){
                        opts += '<option value="'+item.id+'">'+item.dept_name+'</option>';
                    });
                    layero.find('select[name="department_id"]').html(opts);
                    form.render('select'); // This might fail inside layer success if form not found in layero scope properly or needs re-render
                    // Actually form.render needs to be called on global form? No, inside layer.
                    
                    if(data && data.department_id){
                         layero.find('select[name="department_id"]').val(data.department_id);
                         form.render('select');
                    }
                });
                
                 $.get('/api/role/list', function(res){
                    var opts = '<option value="">请选择角色</option>';
                    layui.each(res.data, function(i, item){
                        opts += '<option value="'+item.id+'">'+item.role_name+'</option>';
                    });
                    layero.find('select[name="role_id"]').html(opts);
                    if(data && data.role_id){
                         layero.find('select[name="role_id"]').val(data.role_id);
                    }
                    form.render('select');
                });
                
                if(data){
                    form.val('userForm', data);
                }
                
                form.on('submit(save)', function(d){
                    $.post('/api/user/save', d.field, function(res){
                        if(res.code === 0){
                            layer.msg('保存成功');
                            layer.close(index);
                            table.reload('userTable');
                        } else {
                            layer.msg(res.msg, {icon: 2});
                        }
                    });
                    return false;
                });
            }
        });
    }
});
</script>

<script type="text/html" id="formTpl">
    <form class="layui-form" lay-filter="userForm" style="padding: 20px;">
        <input type="hidden" name="id">
        <div class="layui-form-item">
            <label class="layui-form-label">用户名</label>
            <div class="layui-input-block">
                <input type="text" name="username" required lay-verify="required" placeholder="登录账号" class="layui-input">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label">姓名</label>
            <div class="layui-input-block">
                <input type="text" name="realname" required lay-verify="required" placeholder="真实姓名" class="layui-input">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label">密码</label>
            <div class="layui-input-block">
                <input type="password" name="password" placeholder="留空则不修改(新增为默认Aa123456)" class="layui-input">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label">部门</label>
            <div class="layui-input-block">
                <select name="department_id" lay-verify="required"></select>
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label">角色</label>
            <div class="layui-input-block">
                <select name="role_id" lay-verify="required"></select>
            </div>
        </div>
        <div class="layui-form-item text-center">
            <button class="layui-btn" lay-submit lay-filter="save">保存</button>
        </div>
    </form>
</script>

</body>
</html>
