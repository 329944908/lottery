<?php
namespace app\common\model;
use think\Model;

class User extends Model
{
    protected $resultSetType = 'collection';

    protected function initialize()
    {
        parent::initialize();
    }
}
