<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:78:"D:\wwwroot\fshhyy.com\public/../application/admin\view\carorder\no_handle.html";i:1692418594;s:64:"D:\wwwroot\fshhyy.com\application\admin\view\public\header2.html";i:1692416606;}*/ ?>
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
        <script src="/static/lib/layui2.8.dev/layui.js" charset="utf-8"></script>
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
    
    <body>
         <div class="x-nav">
            <span class="layui-breadcrumb">
               <a href="javascript:void(0)">未处理订单</a>
            </span> 
            
            <a class="layui-btn layui-btn-small" style="line-height:1.6em;margin-top:3px;float:right" onclick="location.reload()" title="刷新">
                <i class="layui-icon layui-icon-refresh" style="line-height:30px"></i>
            </a>
        </div>
        <div class="layui-fluid">
            <div class="layui-row layui-col-space15">
                <div class="layui-col-md12">
                    <div class="layui-card">
                        <div class="layui-card-body ">
                            
                        </div>
                        <div class="layui-card-header">
                            <form class="layui-form layui-col-space5" >
                                
                                <div class="layui-input-inline layui-show-xs-block">
                                    <input type="text" name="keyword" placeholder="请输入名称/编号" autocomplete="off" class="layui-input">
                                </div>
                                <div class="layui-input-inline layui-show-xs-block">
                                    <button class="layui-btn" lay-submit="" lay-filter="sreach">
                                        <i class="layui-icon">&#xe615;</i>
                                    </button>
                                </div>
                                <div class="layui-input-inline" style="float: right">
                                </div>
                            </form>
                        </div>
                        <blockquote class="layui-elem-quote" style="margin: 0 1%;padding: 8px;">
						    统计:&nbsp;&nbsp;&nbsp;&nbsp;订单数量:<?php echo $statistics['count']; ?> &nbsp;&nbsp;&nbsp;&nbsp;面积:<?php echo $statistics['area']; ?>
						</blockquote>
                        <div class="layui-card-body ">
                            <table class="layui-table layui-form" lay-filter="demo">
                                <thead>
                                    <tr>                                       
                                        <th lay-data="{field:'number', minWidth:90}">订单编号</th>
                                        <th lay-data="{field:'dealer', minWidth:90}">经销商</th>
                                        <th lay-data="{field:'addtime', minWidth:90}">下单时间</th>
                                        <th lay-data="{field:'count', minWidth:90}">数量</th>
                                        <th lay-data="{field:'area', minWidth:90}">面积</th>
                                        <th lay-data="{field:'car_time', minWidth:90}">下车间时间</th>
                                        <th lay-data="{field:'end_time', minWidth:90}">要求交货时间</th>                                       
                                        <th lay-data="{field:'operate', minWidth:90}">操作</th></tr>
                                </thead>
                                <tbody>
                                    <?php if(is_array($list) || $list instanceof \think\Collection || $list instanceof \think\Paginator): $i = 0; $__LIST__ = $list;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$v): $mod = ($i % 2 );++$i;?>
                                    <tr>
                                        <td><?php echo $v['number']; ?></td>
                                        <td><?php echo $v['dealer']; ?></td>
                                        <td><?php echo date('Y/m/d',$v['addtime']); ?></td>
                                        <td><?php echo $v['count']; ?></td>
                                        <td><?php echo $v['area']; ?></td>
                                        <td><?php if($v['car_time'] == 0): ?>暂无<?php else: ?><?php echo date('Y/m/d',$v['car_time']); endif; ?></td>
                                        <td><?php echo $v['end_time']; ?></td>
                                        <td class="td-manage">
                                            <a title="查看" href="<?php echo url('readOrder',array('id'=>$v['id'])); ?>?<?php echo $getstr; ?>">
                                                <i class="layui-icon">&#xe63c;</i></a>
                                            </a>
                                            <a title="返回营运" href="javascript:void(0)" onclick="back(<?php echo $v['id']; ?>)">
                                                <i class=" layui-icon">&#xe633;</i></a>
                                            </a>
                                        </td>
                                    </tr>
                                     <?php endforeach; endif; else: echo "" ;endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="layui-card-body ">
                            <div class="page">
                                    <?php echo $page; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><iframe name="imgiframe" width="0" height="0"></iframe>
    </body>
    <script>layui.use(['laydate', 'form','table'],
        function() {
            var laydate = layui.laydate;
            var  form = layui.form;
            $ = layui.jquery;
			
			
			var table = layui.table;
            table.init('demo', {
                limit: 15 
            }); 
			
			
             //设置左侧菜单栏的提示数量
            $(function(){
                 $.post("<?php echo url('order/financeNoHandle'); ?>",{id:1},function(obj){                         
                    $('#finance-no-handle',parent.document).text(obj.data);                      
                 },'json');
                 
                 $.post("<?php echo url('carorder/noHandleCount'); ?>",{id:1},function(obj){                         
                    $('#no-handle-count',parent.document).text(obj.data);                      
                 },'json');
            })

        });
        
 function back(id){
            layer.confirm('确认要返回营运吗？',
            function(index) {
                ajaxform("<?php echo url('finance/back'); ?>",{id:id},1);
            });
       }   
    
        
    </script>

</html>