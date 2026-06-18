<?php
namespace app\home\controller;
use app\common\controller\BaseController;

class Index extends BaseController
{
    public function index()
    {
        $user = $this->getSessionUser();
        if ($user) {
            $times = $this->getUserTimes($user['id']);
            $this->assign('user_data', $user);
            $this->assign('times', $times);
        }
        $trophy_arr = $this->fetchModelList('trophy');
        $images = [];
        foreach ($trophy_arr as $key => $value) {
            $images[$key] = 'http://lottery.com/uploads/' . $value['trophy_img'];
        }
        $this->assign('images', $images);
        return $this->fetch();
    }

    public function chance()
    {
        $user = $this->getSessionUser();
        if ($user) {
            $data['is_login'] = 1;
            $times = $this->getUserTimes($user['id']);
            if ($times >= 1) {
                $trophy = model('trophy');
                $prize_arr = $trophy->select()->toArray();
                foreach ($prize_arr as $k => $v) {
                    $arr[$v['id']] = $v['trophy_probability'];
                }
                $prize_id = $this->getRand($arr);
                foreach ($prize_arr as $k => $v) {
                    if ($v['id'] == $prize_id) {
                        $prize_site = $k;
                        break;
                    }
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
                    $status1 = $trophy->where('id', $res['id'])->setField('trophy_stock', "{$new_trophy_stock}");
                    if ($status1) {
                        $order = model('order');
                        $order_data['user_id'] = $user['id'];
                        $order_data['trophy_id'] = $res['id'];
                        $order_data['order_num'] = mt_rand(1000, 9999) . $order_data['user_id'] . $order_data['trophy_id'] . time();
                        $status3 = $order->insert($order_data);
                        if (!$status3) {
                            $new_time = $new_time + 1;
                        }
                    }
                }
                $userModel = model('user');
                $userModel->where('id', $user['id'])->setField('times', "{$new_time}");
            } else {
                $data['times'] = 0;
            }
        } else {
            $data['is_login'] = 0;
        }
        echo json_encode($data);
    }

    protected function getRand($proArr)
    {
        $data = '';
        $proSum = array_sum($proArr);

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

    public function a()
    {
        $data = $this->fetchModelList('trophy');
        var_dump($data);
    }
}
