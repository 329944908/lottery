<?php
namespace app\home\controller;
use think\Controller;
class Order extends Controller
{
	public function lists(){
		if (!isset($_SESSION['me'])) {
			$this->error('请先登录', '/home/User/login');
			return;
		}
		$user_id = intval($_SESSION['me']['id']);
		$order = model('order');
		$data = $order->where(array('user_id'=>$user_id))->select()->toArray();
		if($data){
			foreach ($data as $key => $value) {
				$trophy = $order->trophy()->where('id',$value['trophy_id'])->find()->toArray();
				$data[$key]['trophy_name'] =$trophy['trophy_name'];
			}
		}
		$this->assign('data',$data);	
		return $this->fetch();	
	}
}
