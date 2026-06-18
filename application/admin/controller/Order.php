<?php
namespace app\admin\controller;
use think\Controller;
use think\Db;
class Order extends Controller
{
	public function lists(){
    	$order = model('order');
		$order_lists = $order->select()->toArray();
		foreach ($order_lists as $key => $value) {
			$trophy = $order->trophy()->where('id', $value['trophy_id'])->find();
			$user = $order->user()->where('id', $value['user_id'])->find();
			if ($trophy) {
				$order_lists[$key]['trophy_name'] = $trophy->toArray()['trophy_name'];
			} else {
				$order_lists[$key]['trophy_name'] = '奖品已删除';
			}
			if ($user) {
				$order_lists[$key]['user_name'] = $user->toArray()['name'];
			} else {
				$order_lists[$key]['user_name'] = '用户已删除';
			}
		}
		$this->assign('order_lists', $order_lists);
		return $this->fetch();
    }
    public function send(){
    	if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    		$this->error('无效的订单ID', '/admin/Order/lists');
    		return;
    	}
    	$order_id = intval($_GET['id']);
    	$order = model('order');
    	$exists = $order->where(array('id' => $order_id))->find();
    	if (!$exists) {
    		$this->error('订单不存在', '/admin/Order/lists');
    		return;
    	}
    	$res = $order->where(array('id' => $order_id))->setField('status', 1);
    	if ($res) {
    		$this->success('发货成功', '/admin/Order/lists');
    	} else {
    		$this->error('发货失败，请重试', '/admin/Order/lists');
    	}
    }
}