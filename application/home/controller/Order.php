<?php
namespace app\home\controller;
use think\Controller;
class Order extends Controller
{
	public function lists(){
		if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
			$this->error('无效的用户ID', '/home/Index/index');
			return;
		}
		$user_id = intval($_GET['id']);
		$order = model('order');
		$data = $order->where(array('user_id' => $user_id))->select()->toArray();
		if ($data) {
			foreach ($data as $key => $value) {
				$trophy = $order->trophy()->where('id', $value['trophy_id'])->find();
				if ($trophy) {
					$data[$key]['trophy_name'] = $trophy->toArray()['trophy_name'];
				} else {
					$data[$key]['trophy_name'] = '奖品已删除';
				}
			}
		}
		$this->assign('data', $data);
		return $this->fetch();
	}
}