<?php
namespace app\service;

use app\model\AssetMain;
use app\model\User;
use app\exception\BusinessException;
use think\facade\Db;

class AssetService
{
    public function list(array $params)
    {
        $limit = $params['limit'] ?? 10;
        $query = AssetMain::with(['type', 'brand', 'location', 'status', 'department', 'user'])
            ->departmentFilter();

        if (!empty($params['asset_no'])) {
            $query->where('asset_no', 'like', '%' . $params['asset_no'] . '%');
        }
        if (!empty($params['asset_name'])) {
            $query->where('asset_name', 'like', '%' . $params['asset_name'] . '%');
        }
        if (!empty($params['status_id'])) {
            $query->where('status_id', $params['status_id']);
        }
        if (!empty($params['type_id'])) {
            $query->where('type_id', $params['type_id']);
        }

        return $query->order('create_time', 'desc')->paginate($limit);
    }

    public function generateAssetNo(): string
    {
        $date = date('Ymd');
        $prefix = 'ASSET-' . $date . '-';
        
        $lastAsset = AssetMain::where('asset_no', 'like', $prefix . '%')
            ->order('asset_no', 'desc')
            ->find();
        
        if ($lastAsset) {
            $lastSeq = (int)substr($lastAsset->asset_no, -3);
            $newSeq = $lastSeq + 1;
        } else {
            $newSeq = 1;
        }
        
        return $prefix . str_pad($newSeq, 3, '0', STR_PAD_LEFT);
    }

    public function add(array $data)
    {
        $data['asset_no'] = $this->generateAssetNo();
        $data['status_id'] = 1; // Default idle
        return AssetMain::create($data);
    }

    public function edit(int $id, array $data)
    {
        $asset = AssetMain::find($id);
        if (!$asset) {
            throw new BusinessException('资产不存在', 404);
        }
        // Prevent modifying asset_no
        unset($data['asset_no']);
        $asset->save($data);
        return $asset;
    }

    public function delete(int $id)
    {
        $asset = AssetMain::find($id);
        if (!$asset) {
            throw new BusinessException('资产不存在', 404);
        }
        return $asset->delete();
    }

    public function assign(int $assetId, int $userId)
    {
        Db::startTrans();
        try {
            $asset = AssetMain::find($assetId);
            if (!$asset) {
                throw new BusinessException('资产不存在', 404);
            }
            if ($asset->status_id != 1) { // Only idle assets can be assigned
                 throw new BusinessException('仅闲置中的资产可分配', 400); 
            }
            
            $user = User::find($userId);
            if (!$user) {
                throw new BusinessException('用户不存在', 404);
            }
            
            $asset->user_id = $userId;
            $asset->department_id = $user->department_id;
            $asset->status_id = 2; // In use
            $asset->save();
            
            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            throw $e;
        }
    }

    public function borrow(int $assetId, int $userId, string $expectReturnTime, string $remark = '')
    {
        Db::startTrans();
        try {
            $asset = AssetMain::find($assetId);
            if (!$asset) {
                throw new BusinessException('资产不存在', 404);
            }
            if ($asset->status_id != 1) { 
                 throw new BusinessException('仅闲置中的资产可借用', 400); 
            }
            
            // Create borrow record
            \app\model\AssetBorrow::create([
                'asset_id' => $assetId,
                'borrower_id' => $userId,
                'borrow_time' => date('Y-m-d H:i:s'),
                'expect_return_time' => $expectReturnTime,
                'status' => 1, // Borrowing
                'remark' => $remark
            ]);
            
            $asset->status_id = 3; // Borrowed
            $asset->user_id = $userId; // Optionally track who has it
            $asset->save();
            
            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            throw $e;
        }
    }

    public function returnAsset(int $assetId, string $remark = '')
    {
        Db::startTrans();
        try {
            $asset = AssetMain::find($assetId);
            if (!$asset) {
                throw new BusinessException('资产不存在', 404);
            }
            if ($asset->status_id != 3) { 
                 throw new BusinessException('仅已借出的资产可归还', 400); 
            }
            
            // Update borrow record
            $borrow = \app\model\AssetBorrow::where('asset_id', $assetId)
                ->where('status', 1)
                ->find();
                
            if ($borrow) {
                $borrow->status = 2; // Returned
                $borrow->actual_return_time = date('Y-m-d H:i:s');
                $borrow->remark = $borrow->remark . ' | 归还备注: ' . $remark;
                $borrow->save();
            }
            
            $asset->status_id = 1; // Idle
            $asset->user_id = 0; // Clear user
            $asset->save();
            
            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            throw $e;
        }
    }

    public function recover(int $assetId)
    {
        Db::startTrans();
        try {
            $asset = AssetMain::find($assetId);
            if (!$asset) {
                throw new BusinessException('资产不存在', 404);
            }
            if ($asset->status_id != 2) { 
                 throw new BusinessException('仅使用中的资产可领用退回', 400); 
            }
            
            $asset->status_id = 1; // Idle
            $asset->user_id = 0;
            // Optionally reset department to Asset Dept or keep current? 
            // Usually keep current or move to warehouse. detailed requirement not specified, keeping simple.
            $asset->save();
            
            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            throw $e;
        }
    }
}
