<?php
namespace app\home\controller;
use think\Controller;
use think\Db;
class Index extends Controller
{
    public function index()
    {
    	if (isset($_SESSION['me'])) {
    		$user = model('user');
    		$times = $user->where('id', $_SESSION['me']['id'])->value('times');
    		$user_data = $_SESSION['me'];
    		$this->assign('user_data', $user_data);
    		$this->assign('times', $times);
    	}
    	$trophy = model('trophy');
		$trophy_arr = $trophy->select()->toArray();
		$images = array();
		foreach ($trophy_arr as $key => $value) {
			$images[$key] = 'http://lottery.com/uploads/' . $value['trophy_img'];
		}
		$this->assign('images', $images);
        return $this->fetch();
    }
    public function chance(){
    	$data = array();
    	if (isset($_SESSION['me'])) {
    		$data['is_login'] = 1;
    		$user = model('user');
    		$times = $user->where('id', $_SESSION['me']['id'])->value('times');
    		if ($times >= 1) {
	    		$trophy = model('trophy');
				$prize_arr = $trophy->select()->toArray();
				if (empty($prize_arr)) {
					$data['error'] = '暂无奖品配置';
					echo json_encode($data);
					return;
				}
				$arr = array();
				foreach ($prize_arr as $k => $v) {
				    $arr[$v['id']] = $v['trophy_probability'];
				}
				$prize_id = $this->getRand($arr);
				if ($prize_id === '') {
					$data['error'] = '抽奖异常，请重试';
					echo json_encode($data);
					return;
				}
				$prize_site = 0;
				foreach ($prize_arr as $k => $v) {
				    if ($v['id'] == $prize_id) {
				     	$prize_site = $k;
				     	break;
				    }
				}
				if (!isset($prize_arr[$prize_id - 1])) {
					$data['error'] = '奖品数据异常';
					echo json_encode($data);
					return;
				}
				$res = $prize_arr[$prize_id - 1];
				$data['prize_name'] = $res['trophy_name'];
				$data['prize_site'] = $prize_site + 1;
				$data['prize_id'] = $prize_id;
				$new_time = $times - 1;
				if ($new_time < 0) {
					$new_time = 0;
				}
				if ($res['trophy_price'] != 0) {
					$new_trophy_stock = $res['trophy_stock'] - 1;
					if ($new_trophy_stock < 0) {
						$data['error'] = '该奖品库存不足';
						echo json_encode($data);
						return;
					}
					$status1 = $trophy->where('id', $res['id'])->setField('trophy_stock', "{$new_trophy_stock}");
					if ($status1) {
						$order = model('order');
						$order_data = array();
						$order_data['user_id'] = $_SESSION['me']['id'];
						$order_data['trophy_id'] = $res['id'];
						$order_data['order_num'] = mt_rand(1000, 9999) . $order_data['user_id'] . $order_data['trophy_id'] . time();
						$status3 = $order->insert($order_data);
						if (!$status3) {
							$new_time = $new_time + 1;
							$data['error'] = '订单创建失败';
						}
					} else {
						$data['error'] = '库存更新失败';
						$new_time = $new_time + 1;
					}
				}
				$status2 = $user->where('id', $_SESSION['me']['id'])->setField('times', "{$new_time}");
				if (!$status2) {
					$data['error'] = '抽奖次数更新失败';
				}
    		} else {
    			$data['times'] = 0;
    		}
    	} else {
    		$data['is_login'] = 0;
    	}
		echo json_encode($data);
    }
    function getRand($proArr) {
	    $data = '';
	    $proSum = array_sum($proArr);
	    if ($proSum <= 0) {
	    	return '';
	    }

	    foreach ($proArr as $k => $v) {
	        $randNum = mt_rand(1, $proSum);
	        if ($randNum <= $v) {
	            $data = $k;
	            break;
	        } else {
	            $proSum -= $v;
	        }
	    }
	    unset($proArr);
	    return $data;
	}

}
