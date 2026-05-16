<?php
namespace app\validate;

use think\Validate;

class UserValidate extends Validate
{
    protected $rule = [
        'username' => 'require|max:50|alphaDash',
        'realname' => 'require|max:50',
        'password' => 'min:6',
        'department_id' => 'integer',
    ];

    protected $message = [
        'username.require' => '用户名不能为空',
        'username.alphaDash' => '用户名只能包含字母、数字、下划线和破折号',
        'password.min'     => '密码长度至少6位',
    ];
    
    protected $scene = [
        'add'  => ['username', 'realname', 'password'],
        'edit' => ['realname'],
    ];
}
