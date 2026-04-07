<?php
namespace app\api\controller;

use think\Db;
use think\Controller;

class Order extends Controller
{
	public $secret = '28c8edde3d61a0411511d3b1866f0636';
	
	public function checkSign($data,$signature){
		if(empty($data['timestamp']) || empty($signature)){
			$this->error('签名错误');
		}
		// 对数组的值按key排序
		ksort($data);

		if(md5(urldecode(http_build_query($data)).'&key='.$this->secret) != $signature){
			$this->error('签名错误');
		}
		if(time() - $data['timestamp'] > 60){
			$this->error('签名失效');
		}
	}
	

    public function create()
    {
		//$this->checkSign(request()->except(['signature','product']),request()->post('signature'));
		
		$data 				= request()->only(['addtime','number','dealer','dealer_id','phone','address','building','note','count','area','total_price']);
		
		$product 			= request()->post('product/a');
		if(empty($product)){
		    $this->error('产品不能为空');
		}
		if(empty($data['dealer'])){
		    $this->error('经销商不能为空');
		}		
		if(empty($data['number'])){
		    $this->error('订单号不能为空');
		}		
		if(empty($data['dealer_id'])){
			$dealer_id 		= Db::name('dealer')->where("name",$data['dealer'])->value('id');
			if(empty($dealer_id)){
				$dealer_id 	= Db::name('dealer')->insertGetId(['add_time'=>time(),'name'=>$data['dealer'],'contact'=>$data['phone'],'address'=>$data['address']]);
			}
			$data['dealer_id'] 	= $dealer_id;
		}
		if(empty($data['dealer_id'])){
		    $this->error('经销商不存在或创建失败');
		}
		if(empty($data['addtime'])){
			$data['addtime']	= date('Y-m-d');
		}
		if(empty($data['addtime'])){
			$data['addtime']	= date('Y-m-d');
		}		
		$data['addtime']		= strtotime($data['addtime']);
		$data['end_time']		= date('Y-m-d',strtotime('+10 days', $data['addtime']));
		$data['make_time']		= date('Y-m-d',strtotime('+8 days', $data['addtime']));
		$data['send_address']	= $data['address'];
		$data['type']			= 1;
		$data['add_type']		= 1;
		$data['status']			= 1;
		$data['status2']		= 1;
		$data['is_printing']	= 0;
		$data['uid']			= 1;
		$data['sales_name']		= 'admin';
		
		Db::startTrans();
		try{
			$orderid			= Db::name('order')->insertGetId($data);
			
			$price 					= [];
			$sns 					= [];
			foreach($product as $vo){
				
				$vo['name']			= $vo['product_series'];
				$vo['material']			= $vo['product_series'].$vo['product_name'].$vo['product_model'];
				if(empty($vo['product_id'])){
					$series_id 		= Db::name('series')->where("name",$vo['name'])->value('id');
					if(empty($series_id)){
						$series_id 	= Db::name('series')->insertGetId(['name'=>$vo['name'],'price'=>$vo['price'],'price_show'=>0]);
					}
				}else{
					$series_id		= $vo['product_id'];
				}
				
				if(empty($vo['alum_color_id'])){
					$alum_color_id 		= Db::name('bom_color')->where("name",$vo['alum_color'])->value('id');
					if(empty($alum_color_id)){
						$alum_color_id 	= Db::name('bom_color')->insertGetId(['name'=>$vo['alum_color'],'attr'=>'常规色']);
					}
				}else{
					$alum_color_id	= $vo['alum_color_id'];
				}	
				$alum_color 		= serialize([$alum_color_id=>$vo['alum_color']]);

				$vo['yarn_name']	= $vo['yarn_name'].$vo['yarn_color'];
				if(empty($vo['yarn_id'])){
					$yarn_id 		= Db::name('bom_yarn')->where("name",$vo['yarn_name'])->where("thickness",$vo['yarn_thickness'])->value('id');
					if(empty($yarn_id)){
						$yarn_id 	= Db::name('bom_yarn')->insertGetId(['name'=>$vo['yarn_name'],'thickness'=>$vo['yarn_thickness']]);
					}
				}else{
					$yarn_id		= $vo['yarn_id'];
				}		
				
				if(Db::name('series_yarn')->where("yarn_id",$yarn_id)->where("series_id",$series_id)->count() == 0){
					Db::name('series_yarn')->insertGetId(['yarn_id'=>$yarn_id,'series_id'=>$series_id]);
				}
				
				$yarn_color 		= serialize(['id'=>$yarn_id,'name'=>$vo['yarn_name']]);
				$sn 				= create_sn('order_price');	
				while(in_array($sn,$sns)){
					$sn				= create_sn('order_price');	
				}
				$sns[] 				= $sn;
				
				$technology 		= serialize([]);
				$flower				= serialize([]);
				$flower_color		= serialize([]);
				$other_add_price	= serialize([]);

				$price[]	= [
					'series_id'=>$series_id,'name'=>$vo['name'],'material'=>$vo['material'],'alum_color_id'=>$alum_color_id,'alum_color'=>$alum_color,'color_name'=>$vo['alum_color'],
					'position'=>$vo['position'],'all_width'=>$vo['all_width'],'all_height'=>$vo['all_height'],
					'yarn_color'=>$yarn_color,'yarn_thickness'=>$vo['yarn_thickness'],
					'count'=>$vo['count'],'api_image'=>$vo['api_image'],'area'=>$vo['area'],'product_area'=>$vo['product_area']??$vo['area'],
					'price'=>$vo['price'],'rebate'=>$vo['rebate'],'rebate_price'=>$vo['rebate_price'],'all_price'=>$vo['all_price'],
					'sn'=>$sn,'order_id'=>$orderid,'technology'=>$technology,'flower'=>$flower,'flower_color'=>$flower_color,'other_add_price'=>$other_add_price
				];
			}

			$res = Db::name('order_price')->insertAll($price);
		
			 Db::commit();   
		} catch (\Exception $e) {
			Db::rollback();
			return $this->error('操作失败'.$e->getMessage());
		}
		
		return $this->success('成功');
    }

    public function upload()
    {
		$this->checkSign(request()->except(['signature']),request()->post('signature'));
    	$file	= request()->file('file');
		if(empty($file)) {
			return $this->error('未找到上传的文件');
		}
		$info	= $file->validate(['size'=>1024*1024*2,'ext'=>'jpg,png,gif,jpeg','type'=>'image/jpeg,image/png,image/gif'])->move(ROOT_PATH . 'public' . DS . 'upload'. DS. 'api');
		if($info){
			return $this->success('成功',['url'=>'/upload/api/'.str_replace('\\', '/', $info->getSaveName())]);
		}else{
			return $this->error($file->getError());
		}
    }

}
