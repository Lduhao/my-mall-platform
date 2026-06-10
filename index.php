<?php
/**
 * 购物平台首页：展示商品列表+库存修改+销量可视化图表
 * 核心：数据从数据库动态读取，图表实时渲染
 */
require_once 'db.php';

// 查询所有商品数据（用于展示和可视化）
$goods_sql = "SELECT * FROM goods";
$goods_result = $conn->query($goods_sql);

// 准备可视化数据（ECharts需要的格式：数组）
$goods_names = [];  // 商品名称数组
$goods_sales = [];  // 商品销量数组
$goods_stocks = []; // 商品库存数组

// 遍历数据，填充数组
if ($goods_result->num_rows > 0) {
    while ($row = $goods_result->fetch_assoc()) {
        $goods_names[] = $row['goods_name'];
        $goods_sales[] = $row['goods_sales'];
        $goods_stocks[] = $row['goods_stock'];
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>我的自定义购物可视化平台</title>
    <!-- 引入ECharts（百度开源可视化库，不用下载，直接引用） -->
    <script src="https://cdn.jsdelivr.net/npm/echarts/dist/echarts.min.js"></script>
    <!-- 引入jQuery（简化AJAX请求，小白易理解） -->
    <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
    <style>
        /* 简单样式，让页面不丑（小白能看懂的基础CSS） */
        body { font-family: "微软雅黑"; margin: 20px; }
        .title { text-align: center; color: #333; }
        .goods-list { margin: 30px 0; }
        .goods-item { 
            padding: 15px; 
            border: 1px solid #eee; 
            margin: 10px 0; 
            border-radius: 5px;
        }
        .chart-box { width: 900px; height: 400px; margin: 30px auto; }
        .update-btn { 
            background: #0088ff; 
            color: white; 
            border: none; 
            padding: 5px 10px; 
            border-radius: 3px; 
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h1 class="title">📱 我的动态购物可视化小平台</h1>

    <!-- 商品列表（动态从数据库读取） -->
    <div class="goods-list">
        <h2>📦 商品列表（可修改库存）</h2>
        <?php if ($goods_result->num_rows > 0): ?>
            <?php foreach ($goods_result->fetch_all(MYSQLI_ASSOC) as $goods): ?>
                <div class="goods-item">
                    <span>商品：<?php echo $goods['goods_name']; ?></span> | 
                    <span>价格：¥<?php echo $goods['goods_price']; ?></span> | 
                    <span>当前库存：<input type="number" id="stock_<?php echo $goods['id']; ?>" value="<?php echo $goods['goods_stock']; ?>" min="0" style="width: 60px;"> 件</span> | 
                    <span>销量：<?php echo $goods['goods_sales']; ?> 件</span> | 
                    <button class="update-btn" onclick="updateStock(<?php echo $goods['id']; ?>)">修改库存</button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>❌ 暂无商品数据，请先访问 init_db.php 初始化！</p>
        <?php endif; ?>
    </div>

    <!-- 销量可视化图表（ECharts柱状图） -->
    <div class="chart-box" id="salesChart"></div>

    <script>
        // 1. 初始化销量可视化图表
        var salesChart = echarts.init(document.getElementById('salesChart'));
        var chartOption = {
            title: { text: '📈 商品销量统计可视化' },
            xAxis: { type: 'category', data: <?php echo json_encode($goods_names); ?> },
            yAxis: { type: 'value', name: '销量（件）' },
            series: [{ 
                name: '销量', 
                type: 'bar', 
                data: <?php echo json_encode($goods_sales); ?>,
                itemStyle: { color: '#0088ff' }
            }]
        };
        salesChart.setOption(chartOption);

        // 2. 动态修改库存的函数（AJAX异步请求，不刷新页面）
        function updateStock(goodsId) {
            // 获取输入框的新库存值
            var newStock = $('#stock_' + goodsId).val();
            // 发送POST请求到update_stock.php
            $.post('update_stock.php', {
                goods_id: goodsId,
                new_stock: newStock
            }, function(res) {
                // 解析返回的JSON数据
                var result = JSON.parse(res);
                // 弹出提示框
                alert(result.msg);
                // 如果修改成功，刷新页面（小白简化版）
                if (result.code === 0) {
                    location.reload();
                }
            });
        }
    </script>
</body>
</html>
