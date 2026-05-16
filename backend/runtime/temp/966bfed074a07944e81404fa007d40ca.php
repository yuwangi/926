<?php /*a:3:{s:34:"/var/www/html/view/asset/list.html";i:1769765957;s:37:"/var/www/html/view/layout/layout.html";i:1769786515;s:35:"/var/www/html/view/layout/menu.html";i:1769767877;}*/ ?>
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
    <div class="layui-card-header">资产列表</div>
    <div class="layui-card-body">
        <form class="layui-form layui-form-pane" style="margin-bottom: 20px;">
            <div class="layui-form-item">
                <div class="layui-inline">
                    <label class="layui-form-label">资产编号</label>
                    <div class="layui-input-inline">
                        <input type="text" name="asset_no" placeholder="请输入" class="layui-input">
                    </div>
                </div>
                <!-- More filters can be added here -->
                <div class="layui-inline">
                    <button class="layui-btn" lay-submit lay-filter="search">搜索</button>
                    <button type="reset" class="layui-btn layui-btn-primary">重置</button>
                </div>
            </div>
        </form>
        
        <table id="assetTable" lay-filter="assetTable"></table>
        
        <script type="text/html" id="toolbarDemo">
            <div class="layui-btn-container">
                <button class="layui-btn layui-btn-sm" lay-event="add">新增资产</button>
            </div>
        </script>
        
        <script type="text/html" id="barDemo">
            <a class="layui-btn layui-btn-xs" lay-event="edit">编辑</a>
            <a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="del">删除</a>
            
            {{#  if(d.status_id == 1){ }}
                <a class="layui-btn layui-btn-normal layui-btn-xs" lay-event="assign">分配</a>
                <a class="layui-btn layui-btn-warm layui-btn-xs" lay-event="borrow">借用</a>
            {{#  } }}
            
            {{#  if(d.status_id == 2){ }}
                <a class="layui-btn layui-btn-primary layui-btn-xs" lay-event="recover">退回</a>
            {{#  } }}
            
            {{#  if(d.status_id == 3){ }}
                <a class="layui-btn layui-btn-primary layui-btn-xs" lay-event="return">归还</a>
            {{#  } }}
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
        elem: '#assetTable',
        url: '/api/asset/list',
        toolbar: '#toolbarDemo',
        page: true,
        cols: [[
            {field: 'asset_no', title: '资产编号', width: 180},
            {field: 'asset_name', title: '资产名称', width: 200},
            {field: 'type', title: '类型', width: 120, templet: function(d){ return d.type ? d.type.type_name : ''; }},
            {field: 'status', title: '状态', width: 100, templet: function(d){
                var color = d.status ? d.status.color : 'gray';
                var name = d.status ? d.status.status_name : '';
                return '<span class="layui-badge layui-bg-' + color + '">' + name + '</span>';
            }},
            {field: 'department', title: '所属部门', width: 150, templet: function(d){ return d.department ? d.department.dept_name : ''; }},
            {field: 'user', title: '使用人', width: 120, templet: function(d){ return d.user ? d.user.realname : ''; }},
            {fixed: 'right', title: '操作', width: 250, toolbar: '#barDemo'}
        ]]
    });
    
    // Search
    form.on('submit(search)', function(data){
        table.reload('assetTable', {
            where: data.field,
            page: {curr: 1}
        });
        return false;
    });
    
    // Toolbar
    table.on('toolbar(assetTable)', function(obj){
        if(obj.event === 'add'){
            layer.open({
                type: 2,
                title: '新增资产',
                content: '/asset/add',
                area: ['800px', '600px'],
                end: function(){
                    table.reload('assetTable');
                }
            });
        }
    });
    
    // Tool
    table.on('tool(assetTable)', function(obj){
        var data = obj.data;
        if(obj.event === 'edit'){
            layer.open({
                type: 2,
                title: '编辑资产',
                content: '/asset/add?id=' + data.id,
                area: ['800px', '600px'],
                end: function(){
                    table.reload('assetTable');
                }
            });
        } else if(obj.event === 'del'){
            layer.confirm('确定删除该资产吗?', function(index){
                $.post('/api/asset/delete', {id: data.id}, function(res){
                    if(res.code === 0){
                        layer.msg('删除成功');
                        obj.del();
                    } else {
                        layer.msg(res.msg, {icon: 2});
                    }
                });
                layer.close(index);
            });
        } else if(obj.event === 'assign'){
            layer.open({
                type: 2,
                title: '资产分配',
                content: '/asset/assign?id=' + data.id,
                area: ['500px', '400px'],
                end: function(){
                    table.reload('assetTable');
                }
            });
        } else if(obj.event === 'borrow'){
            layer.open({
                type: 2,
                title: '资产借用',
                content: '/asset/borrow?id=' + data.id,
                area: ['500px', '450px'],
                end: function(){
                    table.reload('assetTable');
                }
            });
        } else if(obj.event === 'return'){
            layer.prompt({title: '请输入归还备注', formType: 2}, function(value, index){
                $.post('/api/asset/return', {asset_id: data.id, remark: value}, function(res){
                     if(res.code === 0){
                        layer.msg('归还成功');
                        table.reload('assetTable');
                    } else {
                        layer.msg(res.msg, {icon: 2});
                    }
                });
                layer.close(index);
            });
        } else if(obj.event === 'recover'){
            layer.confirm('确定要退回该资产吗（将变更为闲置状态）?', function(index){
                $.post('/api/asset/recover', {asset_id: data.id}, function(res){
                     if(res.code === 0){
                        layer.msg('退回成功');
                        table.reload('assetTable');
                    } else {
                        layer.msg(res.msg, {icon: 2});
                    }
                });
                layer.close(index);
            });
        }
    });
});

</script>

</body>
</html>
