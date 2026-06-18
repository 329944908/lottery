<?php
namespace app\admin\controller;
class Cards extends Base
{
	public function add(){
		return $this->fetch();
	}
	public function doAdd(){
		$num = isset($_POST['num']) ? intval($_POST['num']) : 0;
		if ($num <= 0 || $num > 1000) {
			$this->error('请输入有效的生成数量(1-1000)', '/admin/Cards/add');
			return;
		}
		$data =array();
		for ($i=0; $i <$num ; $i++) {
			$cards =array(
				'cardNumber' =>generate_number(),
				'cardPassword'=>generate_password(),
			); 
			$data[] = $cards;
		}
		$card=model('Cards');
		foreach ($data as $key => $value) {
			$res = $card->insert($value);
		}
		if($res){
			$this->success('卡密生成成功','/admin/Cards/lists');
		}else{
			$this->error('卡密生成失败','/admin/Cards/lists');
		}
	}
	public function lists(){
		$card=model('Cards');
		$data = $card->select()->toArray();
		$this->assign('data',$data);
		return $this->fetch();
	}

}
