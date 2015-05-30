<?php

return array(

    'storage' => 'Session',

    'consumers' => array(

        'Google' => array(
            'client_id'     => Settings::get('google_client_id'),
            'client_secret' => Settings::get('google_client_secret'),
            'redirect_url'  => url('/social/google'),
            'scope'         => array('userinfo_email', 'userinfo_profile'),
        ),
    )
);
