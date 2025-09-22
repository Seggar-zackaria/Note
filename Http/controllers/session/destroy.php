<?php

(new Core\Authenticator)->logout();

redirect('/login');