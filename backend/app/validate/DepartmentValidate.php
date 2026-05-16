<?php
namespace app\validate;

use think\Validate;

class DepartmentValidate extends Validate
{
    protected $rule = [
        'dept_name' => 'require|max:100',
        'parent_id' => 'integer',
        'sort'      => 'integer',
    ];

    protected $message = [
        'dept_name.require' => '部门名称不能为空',
    ];
}
