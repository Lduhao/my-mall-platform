<?php
/**
 * 动态修改商品库存接口（小白理解：点击按钮就能改库存，体现“动态”）
 */
require_once 'db.php';

// 判断是否是POST请求（只有点击按钮才会触发）
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 获取前端传递的商品ID和库存数（过滤非法字符，防注入）
    $goods_id = intval($_POST['goods_id']);
    $new_stock = intval($_POST['new_stock']);

    // 验证参数是否合法
    if ($goods_id <= 0 || $new_stock < 0) {
        echo json_encode(['code' => 1, 'msg' => '参数错误！库存不能为负数']);
        exit;
    }

    // 更新库存的SQL
    $update_sql = "UPDATE goods SET goods_stock = $new_stock WHERE id = $goods_id";
    if ($conn->query($update_sql) === TRUE) {
        echo json_encode(['code' => 0, 'msg' => '库存修改成功！']);
    } else {
        echo json_encode(['code' => 1, 'msg' => '修改失败：' . $conn->error]);
    }

    $conn->close();
    exit;
}
?>
