<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => 'Sentinella',
    'description' => 'Configurare il servizio di monitoraggio degli errori Sentry.',
    'saved' => 'Le impostazioni sono state salvate con successo.',
    'dsn_saved' => 'Un valore è salvato. Lascia vuoto per mantenerlo.',
    'fields' => [
        'dsn' => 'DSN',
        'sample_rate' => 'Frequenza di campionamento',
        'traces_sample_rate' => 'Frequenza di campionamento della traccia',
        'profiles_sample_rate' => 'Frequenza di campionamento del profilo',
        'environment' => 'Ambiente',
    ],
];
