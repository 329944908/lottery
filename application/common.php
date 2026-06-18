<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006-2016 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: 流年 <liu21st@gmail.com>
// +----------------------------------------------------------------------

// 应用公共文件

$allowedUploadExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
$maxUploadSize = 2 * 1024 * 1024; // 2MB

function upload($name){
    global $allowedUploadExtensions, $maxUploadSize;
    // 获取表单上传文件 例如上传了001.jpg
    $file = request()->file($name);
    
    // 移动到框架应用根目录/public/uploads/ 目录下
    if($file){
        $info = $file->validate([
            'size' => $maxUploadSize,
            'ext'  => implode(',', $allowedUploadExtensions),
            'type' => 'image/jpeg,image/png,image/gif,image/bmp,image/webp',
        ])->move(ROOT_PATH . 'public' . DS . 'uploads');
        if($info){
            return $info->getSaveName();
        }else{
            return false;
        }
    }
}
