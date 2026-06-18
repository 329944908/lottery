<?php
namespace app\home\controller;
use app\common\controller\BaseController;

class Order extends BaseController
{
    public function lists()
    {
        $order = model('order');
        $user_id = $_GET['id'];
        $data = $order->where(array('user_id' => $user_id))->select()->toArray();
        if ($data) {
            $this->resolveOrderTrophyNames($data, $order);
        }
        $this->assign('data', $data);
        return $this->fetch();
    }
}
