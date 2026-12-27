<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => 'Часовник',
    'description' => 'Конфигурирайте услугата за наблюдение на грешки Sentry.',
    'saved' => 'Настройките са запазени успешно.',
    'dsn_saved' => 'Има запазена стойност. Оставете празно, за да я запазите.',
    'fields' => [
        'dsn' => 'ДСН',
        'sample_rate' => 'Честота на вземане на проби',
        'traces_sample_rate' => 'Честота на семплиране на следите',
        'profiles_sample_rate' => 'Честота на дискретизация на профила',
        'environment' => 'Околна среда',
    ],
];
