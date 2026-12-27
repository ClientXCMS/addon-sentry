<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => '哨兵',
    'description' => '配置Sentry错误监控服务。',
    'saved' => '设置已成功保存。',
    'dsn_saved' => '已保存一个值。留空则保留该值。',
    'fields' => [
        'dsn' => '数据服务网络',
        'sample_rate' => '采样率',
        'traces_sample_rate' => '迹线采样率',
        'profiles_sample_rate' => '轮廓采样率',
        'environment' => '环境',
    ],
];
