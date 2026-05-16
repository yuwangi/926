<?php /*a:3:{s:40:"/var/www/html/view/department/index.html";i:1769766306;s:37:"/var/www/html/view/layout/layout.html";i:1769786515;s:35:"/var/www/html/view/layout/menu.html";i:1769767877;}*/ ?>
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
    <div class="layui-card-header">部门管理</div>
    <div class="layui-card-body">
         <div style="padding-bottom: 10px;">
            <button class="layui-btn layui-btn-sm" id="btnAdd">新增部门</button>
        </div>
        <table id="deptTable" lay-filter="deptTable"></table>
        
        <script type="text/html" id="barDemo">
            <a class="layui-btn layui-btn-xs" lay-event="edit">编辑</a>
            <a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="del">删除</a>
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
    
    // Department is tree table ideally. But simple table for now since Service returns list.
    // If list has hierarchy, need proper tree table or just list with indentation.
    // Service returns all.
    
    table.render({
        elem: '#deptTable',
        url: '/api/department/list',
        page: false,
        cols: [[
            {field: 'id', title: 'ID', width: 80, sort: true},
            {field: 'dept_name', title: '部门名称', width: 200},
            {field: 'parent_id', title: '父级ID', width: 100},
             {field: 'sort', title: '排序', width: 80},
            {field: 'create_time', title: '创建时间', width: 160},
            {fixed: 'right', title: '操作', width: 150, toolbar: '#barDemo'}
        ]]
    });
    
     $('#btnAdd').on('click', function(){
        openForm();
    });
    
    table.on('tool(deptTable)', function(obj){
        var data = obj.data;
        if(obj.event === 'del'){
            layer.confirm('确定删除该部门吗?', function(index){
                $.post('/api/department/delete', {id: data.id}, function(res){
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
        }
    });
    
    function openForm(data){
         layer.open({
            type: 1,
            title: (data ? '编辑' : '新增') + '部门',
             area: ['500px', '300px'],
            content: $('#formTpl').html(),
            success: function(layero, index){
                 // Load Parents? Or just text input for ID for now. 
                 // Simple implementation: Dropdown for parent
                 $.get('/api/department/list', function(res){
                     var opts = '<option value="0">顶级部门</option>';
                     layui.each(res.data, function(i, item){
                         if(!data || item.id != data.id){ // Prevent selecting self as parent
                             opts += '<option value="'+item.id+'">'+item.dept_name+'</option>';
                         }
                     });
                     layero.find('select[name="parent_id"]').html(opts);
                     if(data && data.parent_id){
                         layero.find('select[name="parent_id"]').val(data.parent_id);
                     }
                     form.render('select');
                 });
                 
                if(data){
                    form.val('deptForm', data);
                }
                form.on('submit(save)', function(d){
                    $.post('/api/department/save', d.field, function(res){
                        if(res.code === 0){
                            layer.msg('保存成功');
                            layer.close(index);
                            table.reload('deptTable');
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
    <form class="layui-form" lay-filter="deptForm" style="padding: 20px;">
        <input type="hidden" name="id">
        <div class="layui-form-item">
            <label class="layui-form-label">部门名称</label>
            <div class="layui-input-block">
                <input type="text" name="dept_name" required lay-verify="required" placeholder="请输入名称" class="layui-input">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label">上级部门</label>
            <div class="layui-input-block">
                <select name="parent_id"></select>
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label">排序</label>
            <div class="layui-input-block">
                <input type="number" name="sort" value="0" class="layui-input">
            </div>
        </div>
        <div class="layui-form-item text-center">
            <button class="layui-btn" lay-submit lay-filter="save">保存</button>
        </div>
    </form>
</script>

</body>
</html>
