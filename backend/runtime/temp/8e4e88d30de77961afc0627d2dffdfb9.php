<?php /*a:3:{s:35:"/var/www/html/view/index/index.html";i:1769825552;s:37:"/var/www/html/view/layout/layout.html";i:1769786515;s:35:"/var/www/html/view/layout/menu.html";i:1769767877;}*/ ?>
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
            
<div class="layui-row layui-col-space15">
    <div class="layui-col-md6">
        <div class="layui-card">
            <div class="layui-card-header">部门资产占比</div>
            <div class="layui-card-body">
                <div id="deptChart" style="width: 100%;height:300px;"></div>
            </div>
        </div>
    </div>
    <div class="layui-col-md6">
        <div class="layui-card">
            <div class="layui-card-header">资产状态分布</div>
            <div class="layui-card-body">
                <div id="statusChart" style="width: 100%;height:300px;"></div>
            </div>
        </div>
    </div>
</div>
<div class="layui-row layui-col-space15">
    <div class="layui-col-md6">
        <div class="layui-card">
            <div class="layui-card-header">资产分类统计</div>
            <div class="layui-card-body">
                <div id="typeChart" style="width: 100%;height:300px;"></div>
            </div>
        </div>
    </div>
    <div class="layui-col-md6">
        <div class="layui-card">
            <div class="layui-card-header">近30日资产新增趋势</div>
            <div class="layui-card-body">
                <div id="trendChart" style="width: 100%;height:300px;"></div>
            </div>
        </div>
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
layui.use(['layer'], function(){
    var layer = layui.layer;
    var $ = layui.$;
    
    // Dept Chart
    var deptChart = echarts.init(document.getElementById('deptChart'));
    $.get('/api/dashboard/dept-stats', function(res){
        if(res.code === 0){
            deptChart.setOption({
                tooltip: {trigger: 'item'},
                series: [{
                    type: 'pie',
                    radius: '50%',
                    data: res.data
                }]
            });
        }
    });
    
    // Status Chart
    var statusChart = echarts.init(document.getElementById('statusChart'));
    $.get('/api/dashboard/status-stats', function(res){
        if(res.code === 0){
            statusChart.setOption({
                tooltip: {trigger: 'item'},
                series: [{
                    type: 'pie',
                    radius: ['40%', '70%'],
                    data: res.data
                }]
            });
        }

    });

    // Type Chart
    var typeChart = echarts.init(document.getElementById('typeChart'));
    $.get('/api/dashboard/type-stats', function(res){
        if(res.code === 0){
            typeChart.setOption({
                tooltip: {trigger: 'item'},
                series: [{
                    type: 'pie',
                    radius: '50%',
                    data: res.data
                }]
            });
        }
    });

    // Trend Chart
    var trendChart = echarts.init(document.getElementById('trendChart'));
    $.get('/api/dashboard/trend', function(res){
        if(res.code === 0){
            var dates = res.data.map(item => item.date);
            var counts = res.data.map(item => item.count);
            trendChart.setOption({
                tooltip: {trigger: 'axis'},
                xAxis: {type: 'category', data: dates},
                yAxis: {type: 'value'},
                series: [{
                    data: counts,
                    type: 'line',
                    smooth: true
                }]
            });
        }
    });
});
</script>

</body>
</html>
