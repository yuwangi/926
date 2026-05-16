<?php
namespace app\validate;

use think\Validate;

class AssetValidate extends Validate
{
    protected $rule = [
        'asset_name' => 'require|max:200',
        'type_id'    => 'require|integer',
        'status_id'  => 'integer',
        'department_id' => 'integer',
    ];

    protected $message = [
        'asset_name.require' => '资产名称不能为空',
        'asset_name.max'     => '资产名称最多200个字符',
        'type_id.require'    => '请选择资产类型',
    ];
}
