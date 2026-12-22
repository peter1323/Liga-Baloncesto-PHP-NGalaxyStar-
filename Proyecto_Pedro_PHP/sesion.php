<?php

    // Abre la sesión. Con Lax, un formulario puesto en otra web no puede usar la sesión del usuario
    session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
