<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:78:"D:\wwwroot\fshhyy.com\public/../application/admin\view\allorder\print_buy.html";i:1702610046;s:63:"D:\wwwroot\fshhyy.com\application\admin\view\public\header.html";i:1775293199;}*/ ?>
<!DOCTYPE html>
<html class="x-admin-sm">
    <head>
        <meta charset="UTF-8">
        <title>佛山恒辉</title>
        <meta name="renderer" content="webkit|ie-comp|ie-stand">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<!--        <meta name="viewport" content="width=device-width,user-scalable=yes, minimum-scale=0.4, initial-scale=0.8,target-densitydpi=low-dpi" />-->
        <meta http-equiv="Cache-Control" content="no-siteapp" />
        <link rel="stylesheet" href="/static/css/font.css">
        <link rel="stylesheet" href="/static/css/xadmin.css">
        <!-- <link rel="stylesheet" href="/static/css/theme5.css"> -->
        <script src="/static/lib/layui/layui.js" charset="utf-8"></script>
        <script type="text/javascript" src="/static/js/xadmin.js"></script> 
        <script type="text/javascript" src="/static/js/erp.js"></script>       
        <!-- 让IE8/9支持媒体查询，从而兼容栅格 -->
        <!--[if lt IE 9]>
          <script src="https://cdn.staticfile.org/html5shiv/r29/html5.min.js"></script>
          <script src="https://cdn.staticfile.org/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
        <script>
            // 是否开启刷新记忆tab功能
             var is_remember = false;
        </script>
    </head>
<style>
    body{background-color: #fff;}
    .center{ text-align: center;margin: 10px 0; font-size: 28px; color: #000; font-weight: bold;}
    .title{ display: inline-block;width: 32%; margin: 5px 0;}
    .all{ display: inline-block;width: 10%;}
    td{text-align: center;}
    .layui-table td{ color: #000;border-color:#000; padding:10px 0px;}
    .layui-col-md12{ padding-top: 0px; padding-bottom: 0px; }
		@media print {
            INPUT {
                display: none;
            }
            #print{display:none;}
        }

</style>   
<body>
    <div class="layui-fluid">
        <div class="layui-row layui-col-space15">
            <div class="layui-col-md12">
                <h3 class="center" style="font-size:2vw; line-height: 40px">广东恒辉窗花制品有限公司(订购清单)</h3>
                <div>
                    <!-- <table border="0" cellspacing="0" cellpadding="0" width="100%">
                        <tr>
                            <td>客户名称:<?php echo $order['dealer']; ?></td>
                            <td style="padding-left: 10px;">客户电话:<?php echo $order['phone']; ?></td>
                            <td style="padding-left: 10px; text-align:right;">订单日期:<?php echo date('Y-m-d',$order['addtime']); ?></td>
                        </tr>
                        <tr>
                            <td>送货地址:<?php echo $order['send_address']; ?></td>
                            <td style="padding-left: 10px;">订单编号:<?php echo $order['number']; ?></td>
                            <td style="padding-left: 10px; text-align:right;">预出库:<?php echo $order['end_time']; ?></td>
                        </tr>
                    </table> -->
                    <div class="title" style="width: 25%">客户名称:<?php echo $order['dealer']; ?></div>
                    <div class="title" style="width: 32%;text-align: left;">客户电话:<?php echo $order['phone']; ?>/13798211946</div>
                    <div class="title" style="width: 20%;text-align: left;">订单日期:<?php echo date('Y-m-d',$order['addtime']); ?></div>
                    <div class="title" style="width: 57.5%;text-align: left;">送货地址:<?php echo $order['send_address']; ?></div>
                    <div class="title" style="width: 21%;">订单编号:<?php echo $order['number']; ?></div>
                    <div class="title" style="width: 20%;float: right;text-align: right;"><!-- 预出库:<?php echo $order['end_time']; ?> --></div>
                		<div style='position: absolute;top:0px;right: 80px;'><img src='<?php echo $order['qrcode']; ?>' width="60" /></div>
                		<div style='position: absolute;top:0px;right: 10px;'><img src='/static/images/fahuo.jpg' width="60" /></div>
                </div>
            </div>
            <div class="layui-col-md12">
                <table class="layui-table layui-form" style='margin-bottom:0px'>
                        <tr>                                       
                            <!--<td>栏号</td>-->
                            <td width="3%">编号</td>
                            <td width="5%">名称</td>
                            <td width="18%">材质 - 花类</td>
                            <td width="12%">铝型/花件颜色</td>
                            <td width="3%">单位</td>
                            <td width="5%">宽</td>
                            <td width="5%">高</td>
                            <td width="3%">个数</td>
                            <td width="5%">面积</td>
                            <td width="7%">单价</td>
                            <td width="7%">折后价</td>
                            <td width="10%">总金额</td>
                            <td width="9%">备注</td>
                        </tr>
                        <?php if(is_array($product) || $product instanceof \think\Collection || $product instanceof \think\Paginator): $i = 0; $__LIST__ = $product;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$v): $mod = ($i % 2 );++$i;?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $v['name']; ?></td>
                            <td><?php echo $v['material']; ?> - <?php echo $v['flower_type']; ?></td>
                            <td><?php echo $v['color_name']; ?></td>
                            <td>㎡</td>
                            <td><?php echo $v['all_width']; ?></td>
                            <td><?php echo $v['all_height']; ?></td>
                            <td><?php echo $v['count']; ?></td>
                            <td><?php echo $v['area']; ?></td>
                            <td><?php echo $v['price']; ?></td>
                            <td><?php echo $v['rebate_price']; ?></td>
                            <td><?php echo $v['all_price']; ?></td>
                            <td><?php echo $v['note']; ?></td>
                        </tr>
                        <?php endforeach; endif; else: echo "" ;endif; if(is_array($material) || $material instanceof \think\Collection || $material instanceof \think\Paginator): $i = 0; $__LIST__ = $material;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$v): $mod = ($i % 2 );++$i;?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $v['name']; ?></td>
                            <td><?php echo $v['type']; ?></td>
                            <td><?php echo $v['color']; ?></td>
                            <td><?php echo $v['unit']; ?></td>
                            <td><?php echo $v['width']; ?></td>
                            <td><?php echo $v['height']; ?></td>
                            <td><?php echo $v['count']; ?></td>
                            <td><?php echo $v['area']; ?></td>
                            <td><?php echo $v['price']; ?></td>
                            <td><?php echo $v['rebate_price']; ?></td>
                            <td><?php echo $v['all_price']; ?></td>
                            <td></td>
                        </tr>
                        <?php endforeach; endif; else: echo "" ;endif; ?>
                        <tr>
                            <td>备注</td>
                            <td colspan="12"><?php echo $order['note']; ?></td>
                        </tr>
                </table>
               <table class="layui-table layui-form" style='margin:0'>
                        <tr>
                            <td>总金额</td>
                            <td><?php echo $order['total_price']; ?></td>
                            <td>总面积</td>
                            <td><?php echo $order['area']; ?></td>
                            <td>总数量</td>
                            <td><?php echo $order['count']; ?></td>
                            <td>已付</td>
                            <td><?php echo $order['have_pay']; ?></td>
                            <td>未付</td>
                            <td><?php echo $order['total_price']-$order['have_pay']; ?></td>
                            <td></td>
                        </tr>
                </table>
            </div>
            <div style="width: 80%;float: left">
                <p>特别说明</p>
                <p>一、敬请核对价格表中型号及结算方式，此单一旦签字认可及作为欠条凭证；</p>
                <!-- <p>二、汇款账户如下：<br/>
                收款人：唐萍<br/>
                1.开户行：中国建设银行深圳罗岗支行卡号：6227 0072 0024 0598 021 ；
                2.对公账户名称：广东恒辉窗花制品有限公司，账号：4102 6000 0400 16446 ；
                开户行：中国农业银行股份有限公司深圳市罗岗支行。
                </p> -->
                <p>二、客户核对订单后，给予50%订金，订货生效，订单核对并确认3小时后不可修改，如需修改，费用另计。</p>
                <p>三、若有不祥，请咨询营运部或区销售人员。电话：0757-85618299 85618399，传真：0757-81091999。</p>
            </div>    
            <div style="width: 15%;float: left">
                <h3>客户已收货未付款签字</h3>
            </div>
            
        </div>
    </div>
		
    <div class="layui-col-md12">
    <button class="layui-btn" id="print" type='button' onClick="window.print()" style="margin-left: 40%;">立即打印</button>              
    </div>
</body>
<script src="/static/js/jquery.min.js" charset="utf-8"></script>
<script>
  
</script>
</html>
