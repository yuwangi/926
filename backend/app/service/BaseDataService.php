<?php
namespace app\service;

use app\model\AssetType;
use app\model\AssetBrand;
use app\model\AssetLocation;
use app\model\AssetStatus;
use app\exception\BusinessException;

class BaseDataService
{
    protected $models = [
        'type'     => AssetType::class,
        'brand'    => AssetBrand::class,
        'location' => AssetLocation::class,
        'status'   => AssetStatus::class,
    ];
    
    protected function getModel($category)
    {
        if (!isset($this->models[$category])) {
            throw new BusinessException('无效的数据类型', 400);
        }
        return new $this->models[$category];
    }
    
    public function list(string $category, array $params = [])
    {
        $model = $this->getModel($category);
        return $model->order('sort', 'desc')->order('id', 'desc')->select();
    }
    
    public function save(string $category, array $data)
    {
        $model = $this->getModel($category);
        
        $pk = $model->getPk();
        $id = $data[$pk] ?? null;
        
        if ($id) {
            $item = $model->find($id);
            if (!$item) {
                throw new BusinessException('记录不存在', 404);
            }
            $item->save($data);
            return $item;
        } else {
            return $model->create($data);
        }
    }
    
    public function delete(string $category, int $id)
    {
        $model = $this->getModel($category);
        $item = $model->find($id);
        if (!$item) {
            throw new BusinessException('记录不存在', 404);
        }
        
        // Check dependencies if needed (e.g. Asset Type used by Assets)
        // Simple check: if AssetMain uses this ID? 
        // For now, simple delete. In real prod, check counts.
        
        return $item->delete();
    }
}
