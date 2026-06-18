<?php
namespace app\admin\controller;
class Trophy extends Base
{
    public function lists(){
    	$trophy = model('trophy');
		$trophy_lists = $trophy->select()->toArray();
 		$this->assign('trophy_lists',$trophy_lists);
 		return $this->fetch();
    }
    public function edit(){
    	$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    	if ($id <= 0) {
    		$this->error('无效的奖品ID', '/admin/Trophy/lists');
    		return;
    	}
    	$trophy = model('trophy');
		$trophy_info= $trophy->where(array('id'=>$id))->find()->toArray();
    	$this->assign('trophy_info',$trophy_info);
    	return $this->fetch();
    }
    public function doEdit(){
    	$id = isset($_POST['trophy_id']) ? intval($_POST['trophy_id']) : 0;
    	if ($id <= 0) {
    		$this->error('无效的奖品ID', '/admin/Trophy/lists');
    		return;
    	}
    	$trophy_name = isset($_POST['trophy_name']) ? htmlspecialchars(trim($_POST['trophy_name']), ENT_QUOTES, 'UTF-8') : '';
    	$trophy_price = isset($_POST['trophy_price']) ? floatval($_POST['trophy_price']) : 0;
    	$trophy_probability = isset($_POST['trophy_probability']) ? intval($_POST['trophy_probability']) : 0;
    	$trophy_stock = isset($_POST['trophy_stock']) ? intval($_POST['trophy_stock']) : 0;
    	if (empty($trophy_name)) {
    		$this->error('奖品名称不能为空', '/admin/Trophy/lists');
    		return;
    	}
    	$image = upload('trophy_img');
    	if($image){
    		$data = array(
	    		'trophy_name' => $trophy_name,
	    		'trophy_price' => $trophy_price,
	    		'trophy_probability' => $trophy_probability,
	    		'trophy_stock' => $trophy_stock,
	    		'trophy_img' =>$image,
	    		);
	    	$trophy = model('trophy');
			$res= $trophy->where(array('id'=>$id))->update($data);
	    	if($res){
	    		$this->success('更新成功','/admin/Trophy/lists');
	    	}else{
	    		$this->error('更新失败','/admin/Trophy/lists');
	    	}
    	}	
    }
}
