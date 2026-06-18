<?php
namespace app\admin\controller;
use app\common\controller\BaseController;

class Order extends BaseController
{
    public function lists()
    {
        $order = model('order');
        $order_lists = $order->select()->toArray();
        $this->resolveOrderTrophyNames($order_lists, $order);
        $this->resolveOrderUserNames($order_lists, $order);
        $this->assign('order_lists', $order_lists);
        return $this->fetch();
    }

    public function send()
    {
        $order_id = $_GET['id'];
        $order = model('order');
        $res = $order->where(array('id' => $order_id))->setField('status', 1);
        if ($res) {
            $this->success('发货成功', '/admin/Order/lists');
        } else {
            $this->error('发货失败，请重试', '/admin/Order/lists');
        }
    }
}
