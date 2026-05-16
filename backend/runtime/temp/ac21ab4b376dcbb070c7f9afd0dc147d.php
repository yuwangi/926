<?php /*a:2:{s:34:"/var/www/html/view/asset/form.html";i:1769828497;s:36:"/var/www/html/view/layout/popup.html";i:1769828477;}*/ ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>资产管理系统</title>
    <link rel="stylesheet" href="/static/layui/css/layui.css">
    <link rel="stylesheet" href="/static/css/modern.css">
    <style>
        body { background: #fff !important; padding: 15px !important; overflow-x: hidden; }
        .layui-card { box-shadow: none; border: none; }
        .layui-card-body { padding: 10px 0; }
    </style>
</head>
<body>
    
<div class="layui-card">
    <div class="layui-card-header">资产信息</div>
    <div class="layui-card-body">
        <form class="layui-form" lay-filter="assetForm">
            <input type="hidden" name="id">
            <div class="layui-form-item">
                <label class="layui-form-label">资产名称</label>
                <div class="layui-input-block">
                    <input type="text" name="asset_name" required lay-verify="required" placeholder="请输入资产名称" class="layui-input">
                </div>
            </div>
            <!-- More fields: type, brand, location... -->
             <div class="layui-form-item">
                <label class="layui-form-label">资产类型</label>
                <div class="layui-input-block">
                    <select name="type_id" id="type_id">
                        <option value="">请选择</option>
                    </select>
                </div>
            </div>
            
            <div class="layui-form-item">
                <div class="layui-input-block">
                    <button class="layui-btn" lay-submit lay-filter="save">保存</button>
                    <button type="reset" class="layui-btn layui-btn-primary">重置</button>
                </div>
            </div>
        </form>
    </div>
</div>

    
    <script src="/static/layui/layui.js"></script>
    
<script>
layui.use(['form', 'layer'], function(){
    var form = layui.form;
    var layer = layui.layer;
    var $ = layui.$;
    
    // Load types
    $.get('/api/common/types', function(res){
        if(res.data){
            layui.each(res.data, function(index, item){
                $('#type_id').append(new Option(item.type_name, item.id));
            });
            form.render('select');
        }
    });
    
    form.on('submit(save)', function(data){
        $.post('/api/asset/save', data.field, function(res){
            if(res.code === 0){
                layer.msg('保存成功', {icon: 1}, function(){
                    // Close iframe if opened in iframe
                    var index = parent.layer.getFrameIndex(window.name);
                    if(index){
                        parent.layer.close(index);
                    } else {
                        location.href = '/asset/list';
                    }
                });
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
