<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => 'Sentinela',
    'description' => 'Configurar o serviço de monitoramento de erros Sentry.',
    'saved' => 'As configurações foram salvas com sucesso.',
    'dsn_saved' => 'Um valor está guardado. Deixe vazio para o manter.',
    'fields' => [
        'dsn' => 'DSN',
        'sample_rate' => 'Taxa de amostragem',
        'traces_sample_rate' => 'Taxa de amostragem de rastreamento',
        'profiles_sample_rate' => 'Taxa de amostragem do perfil',
        'environment' => 'Meio Ambiente',
    ],
];
