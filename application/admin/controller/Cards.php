<?php
namespace app\admin\controller;
use think\Controller;
class Cards extends Controller
{
	public function add(){
		return $this->fetch();
	}
	public function doAdd(){
		if (!isset($_POST['num']) || !is_numeric($_POST['num']) || $_POST['num'] <= 0) {
			$this->error('请输入有效的生成数量', '/admin/Cards/add');
			return;
		}
		$num = intval($_POST['num']);
		$data = array();
		for ($i = 0; $i < $num; $i++) {
			$cards = array(
				'cardNumber'  => generate_number(),
				'cardPassword'=> generate_password(),
			);
			$data[] = $cards;
		}
		$card = model('Cards');
		$failedCount = 0;
		foreach ($data as $key => $value) {
			$res = $card->insert($value);
			if (!$res) {
				$failedCount++;
			}
		}
		if ($failedCount === 0) {
			$this->success('卡密生成成功', '/admin/Cards/lists');
		} elseif ($failedCount < $num) {
			$this->error("部分卡密生成失败（失败{$failedCount}张）", '/admin/Cards/lists');
		} else {
			$this->error('卡密生成失败，请重试', '/admin/Cards/add');
		}
	}
	public function lists(){
		$card = model('Cards');
		$data = $card->select()->toArray();
		$this->assign('data', $data);
		return $this->fetch();
	}

}