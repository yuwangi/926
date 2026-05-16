<?php
namespace app\service;

use app\model\OperationLog;
use think\facade\Request;

class OperationLogService
{
    public function log($type, $object, $result, $before = null, $after = null)
    {
        try {
            OperationLog::create([
                'user_id' => session('user_id') ?? 0,
                'operation_type' => $type,
                'operation_object' => $object,
                'operation_result' => $result ? 1 : 0,
                'before_data' => $before ? json_encode($before, JSON_UNESCAPED_UNICODE) : null,
                'after_data' => $after ? json_encode($after, JSON_UNESCAPED_UNICODE) : null,
                'ip_address' => Request::ip()
            ]);
        } catch (\Exception $e) {
            // Ignore log errors to not block business
        }
    }
    
    public function list(array $params = [])
    {
        $query = OperationLog::with('user')->order('create_time', 'desc');
        return $query->paginate($params['limit'] ?? 10);
    }
}
