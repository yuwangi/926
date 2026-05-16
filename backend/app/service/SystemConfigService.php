<?php
namespace app\service;

use app\model\SystemConfig;
use think\facade\Cache;

class SystemConfigService
{
    public function getAll()
    {
        return SystemConfig::order('sort', 'asc')->select();
    }
    
    public function save(array $data)
    {
        // data structure: array of [id=>val, id=>val] or key=>val? 
        // Usually system config page submits a form with key=>value.
        // But model stores as rows.
        
        foreach ($data as $key => $value) {
            $config = SystemConfig::where('config_key', $key)->find();
            if ($config) {
                $config->config_value = $value;
                $config->save();
            }
        }
        
        // Clear cache
        Cache::delete('sys_config');
        return true;
    }
    
    public function getValue($key, $default = null)
    {
        // Cache this
        $config = Cache::get('sys_config');
        if (!$config) {
            $list = SystemConfig::select();
            $config = [];
            foreach ($list as $item) {
                $config[$item->config_key] = $item->config_value;
            }
            Cache::set('sys_config', $config, 3600);
        }
        
        return $config[$key] ?? $default;
    }
}
