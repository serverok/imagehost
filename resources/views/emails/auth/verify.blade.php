Hi {!! $name !!},

Welcome to {!! Settings::get('site_name') !!}, Your account has been created successfully.

Your account is currently inactive. You cannot use it until you visit the following link.

{!! $verifyUrl !!}

Please do not forget your password as it has been encrypted in our database and we cannot retrieve it for you. However, should you forget your password you can request a new one which will be activated in the same way as this account.

Thanks,

{!! Settings::get('site_name') !!} Team.
