<?php
namespace app\admin\controller;
use think\Controller;
class Trophy extends Controller
{
    public function lists(){
    	$trophy = model('trophy');
		$trophy_lists = $trophy->select()->toArray();
 		$this->assign('trophy_lists', $trophy_lists);
 		return $this->fetch();
    }
    public function edit(){
    	if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    		$this->error('无效的奖品ID', '/admin/Trophy/lists');
    		return;
    	}
    	$id = intval($_GET['id']);
    	$trophy = model('trophy');
		$trophy_info = $trophy->where(array('id' => $id))->find();
		if (!$trophy_info) {
			$this->error('奖品不存在', '/admin/Trophy/lists');
			return;
		}
    	$this->assign('trophy_info', $trophy_info->toArray());
    	return $this->fetch();
    }
    public function doEdit(){
    	if (!isset($_POST['trophy_id']) || !is_numeric($_POST['trophy_id'])) {
    		$this->error('无效的奖品ID', '/admin/Trophy/lists');
    		return;
    	}
    	$id = intval($_POST['trophy_id']);
    	$image = upload('trophy_img');
    	if ($image) {
    		$data = array(
	    		'trophy_name' => $_POST['trophy_name'],
	    		'trophy_price' => $_POST['trophy_price'],
	    		'trophy_probability' => $_POST['trophy_probability'],
	    		'trophy_stock' => $_POST['trophy_stock'],
	    		'trophy_img' => $image,
	    	);
	    	$trophy = model('trophy');
			$res = $trophy->where(array('id' => $id))->update($data);
	    	if ($res) {
	    		$this->success('更新成功', '/admin/Trophy/lists');
	    	} else {
	    		$this->error('更新失败', '/admin/Trophy/lists');
	    	}
    	} elseif ($image === false) {
    		$this->error('图片上传失败，请重试', '/admin/Trophy/edit?id=' . $id);
    	} else {
    		$data = array(
	    		'trophy_name' => $_POST['trophy_name'],
	    		'trophy_price' => $_POST['trophy_price'],
	    		'trophy_probability' => $_POST['trophy_probability'],
	    		'trophy_stock' => $_POST['trophy_stock'],
	    	);
	    	$trophy = model('trophy');
			$res = $trophy->where(array('id' => $id))->update($data);
	    	if ($res) {
	    		$this->success('更新成功', '/admin/Trophy/lists');
	    	} else {
	    		$this->error('更新失败', '/admin/Trophy/lists');
	    	}
    	}
    }
}