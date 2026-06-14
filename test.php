<?php

use Zjk\CmdHandler\CmdHandler;

require "vendor/autoload.php";

$cmd = new CmdHandler();

/**
 * 标题
 */
$cmd->title('CmdHandle Test');

/**
 * 日志
 */
$cmd->info('普通信息');
$cmd->success('成功信息');
$cmd->warning('警告信息');
$cmd->error('错误信息');

/**
 * 输入
 */
$name = $cmd->ask('请输入姓名');

$cmd->info("姓名: {$name}");

$age = $cmd->askInt('请输入年龄');

$cmd->info("年龄: {$age}");

/**
 * 选择
 */
$env = $cmd->select(
    '请选择环境',
    array(
        'dev',
        'test',
        'prod'
    )
);

$cmd->info("环境: {$env}");

/**
 * 确认
 */
if (!$cmd->confirm('是否继续')) {

    $cmd->warning('用户取消');

    exit;
}

/**
 * 表格
 */
$cmd->step('测试表格');

$cmd->table(
    array(
        'id',
        'name',
        'age'
    ),
    array(
        array(1, 'Tom', 18),
        array(2, 'Jack', 20),
        array(3, 'Lucy', 22),
    )
);

/**
 * 文件输入
 */
$file = $cmd->askFile('请输入存在的文件路径');

$cmd->success("文件: {$file}");

/**
 * 进度条
 */
$cmd->step('测试进度条');

$cmd->progressStart(100);

for ($i = 0; $i < 100; $i++) {

    usleep(30000);

    $cmd->progressAdvance();
}

$cmd->progressFinish();

/**
 * 暂停
 */
$cmd->pause();

/**
 * 完成
 */
$cmd->success('全部测试完成');
