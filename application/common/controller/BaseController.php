<?php
namespace app\common\controller;
use think\Controller;

class BaseController extends Controller
{
    /**
     * @return array|null
     */
    protected function getSessionUser()
    {
        return isset($_SESSION['me']) ? $_SESSION['me'] : null;
    }

    /**
     * @param int $userId
     * @return int
     */
    protected function getUserTimes($userId)
    {
        return model('user')->where('id', $userId)->value('times');
    }

    /**
     * @param string $modelName
     * @param array  $where
     * @return array
     */
    protected function fetchModelList($modelName, $where = [])
    {
        $query = model($modelName);
        if (!empty($where)) {
            $query = $query->where($where);
        }
        return $query->select()->toArray();
    }

    /**
     * @param array  $orders
     * @param object $orderModel
     */
    protected function resolveOrderTrophyNames(&$orders, $orderModel)
    {
        foreach ($orders as $key => $value) {
            $trophy = $orderModel->trophy()->where('id', $value['trophy_id'])->find()->toArray();
            $orders[$key]['trophy_name'] = $trophy['trophy_name'];
        }
    }

    /**
     * @param array  $orders
     * @param object $orderModel
     */
    protected function resolveOrderUserNames(&$orders, $orderModel)
    {
        foreach ($orders as $key => $value) {
            $user = $orderModel->user()->where('id', $value['user_id'])->find()->toArray();
            $orders[$key]['user_name'] = $user['name'];
        }
    }
}
