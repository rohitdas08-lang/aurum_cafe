<?php

declare(strict_types=1);

/* =========================================================
AURUM CAFE
ENTERPRISE USER AUTHENTICATION CORE
FILE: /includes/user-auth.php
========================================================= */

/* =========================================================
LOAD DEPENDENCIES
========================================================= */

require_once __DIR__ . '/config.php';

if (
    file_exists(__DIR__ . '/database.php')
) {

    require_once __DIR__ . '/database.php';
}

if (
    file_exists(__DIR__ . '/user-functions.php')
) {

    require_once __DIR__ . '/user-functions.php';
}

/* =========================================================
SECURE SESSION INITIALIZATION
========================================================= */

if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_only_cookies', '1');

    ini_set('session.use_strict_mode', '1');

    ini_set('session.cookie_httponly', '1');

    ini_set('session.cookie_samesite', 'Lax');

    /*
    =====================================================
    ENABLE THIS IN HTTPS PRODUCTION
    =====================================================
    */

    ini_set('session.cookie_secure', '0');

    session_name(
        'AURUM_SHELL_USER_SESSION'
    );

    session_start([

        'cookie_lifetime' => 0,

        'cookie_path' => '/',

        'cookie_domain' => '',

        'cookie_secure' => false,

        'cookie_httponly' => true,

        'cookie_samesite' => 'Lax'

    ]);
}

/* =========================================================
SECURITY CONSTANTS
========================================================= */

if (
    !defined(
        'AURUM_SHELL_SESSION_TIMEOUT'
    )
) {

    define(
        'AURUM_SHELL_SESSION_TIMEOUT',
        1800
    );
}

if (
    !defined(
        'AURUM_SHELL_LOGIN_KEY'
    )
) {

    define(
        'AURUM_SHELL_LOGIN_KEY',
        'aurum_shell_user_id'
    );
}

if (
    !defined(
        'AURUM_SHELL_USER_AGENT_KEY'
    )
) {

    define(
        'AURUM_SHELL_USER_AGENT_KEY',
        'aurum_shell_user_agent'
    );
}

if (
    !defined(
        'AURUM_SHELL_LAST_ACTIVITY_KEY'
    )
) {

    define(
        'AURUM_SHELL_LAST_ACTIVITY_KEY',
        'aurum_shell_last_activity'
    );
}

/* =========================================================
SAFE REDIRECT
========================================================= */

if (
    !function_exists(
        'aurumShellSafeRedirect'
    )
) {

    function aurumShellSafeRedirect(
        string $url
    ): void {

        $url = filter_var(
            $url,
            FILTER_SANITIZE_URL
        );

        header(
            'Location: ' . $url
        );

        exit;
    }
}

/* =========================================================
LOGOUT USER
========================================================= */

if (
    !function_exists(
        'aurumShellLogoutUser'
    )
) {

    function aurumShellLogoutUser(): void
    {

        $_SESSION = [];

        if (
            ini_get('session.use_cookies')
        ) {

            $params =
                session_get_cookie_params();

            setcookie(

                session_name(),

                '',

                time() - 42000,

                $params['path'],

                $params['domain'],

                (bool) $params['secure'],

                (bool) $params['httponly']

            );
        }

        session_destroy();
    }
}

/* =========================================================
INITIALIZE SECURE SESSION
========================================================= */

if (
    !function_exists(
        'aurumShellInitializeSecureSession'
    )
) {

    function aurumShellInitializeSecureSession(): void
    {

        /*
        =================================================
        SESSION FIXATION PROTECTION
        =================================================
        */

        if (
            !isset(
                $_SESSION[
                    'aurum_shell_session_initialized'
                ]
            )
        ) {

            session_regenerate_id(true);

            $_SESSION[
                'aurum_shell_session_initialized'
            ] = true;
        }

        /*
        =================================================
        USER AGENT VALIDATION
        =================================================
        */

        $currentUserAgent =
            $_SERVER['HTTP_USER_AGENT']
            ?? '';

        if (
            isset(
                $_SESSION[
                    AURUM_SHELL_USER_AGENT_KEY
                ]
            )
        ) {

            if (

                $_SESSION[
                    AURUM_SHELL_USER_AGENT_KEY
                ] !== $currentUserAgent

            ) {

                aurumShellLogoutUser();

                aurumShellSafeRedirect(
                    '/AURUM-CAFE/auth/login.php'
                );
            }
        }

        /*
        =================================================
        SESSION TIMEOUT
        =================================================
        */

        if (
            isset(
                $_SESSION[
                    AURUM_SHELL_LAST_ACTIVITY_KEY
                ]
            )
        ) {

            $inactiveTime =
                time() -
                (int) $_SESSION[
                    AURUM_SHELL_LAST_ACTIVITY_KEY
                ];

            if (
                $inactiveTime >
                AURUM_SHELL_SESSION_TIMEOUT
            ) {

                aurumShellLogoutUser();

                aurumShellSafeRedirect(

                    '/AURUM-CAFE/auth/login.php?session=expired'

                );
            }
        }

        /*
        =================================================
        UPDATE SESSION
        =================================================
        */

        $_SESSION[
            AURUM_SHELL_LAST_ACTIVITY_KEY
        ] = time();
    }
}

/* =========================================================
LOGIN USER
========================================================= */

if (
    !function_exists(
        'aurumShellLoginUser'
    )
) {

    function aurumShellLoginUser(
        array $user
    ): bool {

        if (
            empty($user['id'])
        ) {

            return false;
        }

        session_regenerate_id(true);

        $_SESSION[
            AURUM_SHELL_LOGIN_KEY
        ] = (int) $user['id'];

        $_SESSION['user_id'] =
            (int) $user['id'];

        $_SESSION['user_name'] =
            (string) (
                $user['full_name']
                ?? 'Guest'
            );

        $_SESSION['user_email'] =
            (string) (
                $user['email']
                ?? ''
            );

        $_SESSION[
            AURUM_SHELL_USER_AGENT_KEY
        ] =
            $_SERVER['HTTP_USER_AGENT']
            ?? '';

        $_SESSION[
            AURUM_SHELL_LAST_ACTIVITY_KEY
        ] = time();

        $_SESSION[
            'aurum_shell_login_method'
        ] = 'otp';

        $_SESSION[
            'aurum_shell_login_time'
        ] = time();

        return true;
    }
}

/* =========================================================
CHECK LOGIN STATUS
========================================================= */

if (
    !function_exists(
        'aurumShellIsUserLoggedIn'
    )
) {

    function aurumShellIsUserLoggedIn(): bool
    {

        aurumShellInitializeSecureSession();

        return

            isset(
                $_SESSION[
                    AURUM_SHELL_LOGIN_KEY
                ]
            ) &&

            !empty(
                $_SESSION[
                    AURUM_SHELL_LOGIN_KEY
                ]
            );
    }
}

/* =========================================================
REQUIRE LOGIN
========================================================= */

if (
    !function_exists(
        'aurumShellRequireLogin'
    )
) {

    function aurumShellRequireLogin(): void
    {

        if (
            !aurumShellIsUserLoggedIn()
        ) {

            $_SESSION[
                'aurum_shell_redirect_after_login'
            ] =
                $_SERVER['REQUEST_URI']
                ?? '/';

            aurumShellSafeRedirect(
                '/AURUM-CAFE/auth/login.php'
            );
        }
    }
}

/* =========================================================
REDIRECT IF LOGGED IN
========================================================= */

if (
    !function_exists(
        'aurumShellRedirectIfLoggedIn'
    )
) {

    function aurumShellRedirectIfLoggedIn(

        string $redirect =
            '/AURUM-CAFE/user/dashboard.php'

    ): void {

        if (
            aurumShellIsUserLoggedIn()
        ) {

            aurumShellSafeRedirect(
                $redirect
            );
        }
    }
}

/* =========================================================
GET CURRENT USER
========================================================= */

if (
    !function_exists(
        'aurumShellGetCurrentUser'
    )
) {

    function aurumShellGetCurrentUser(): ?array
    {

        if (
            !aurumShellIsUserLoggedIn()
        ) {

            return null;
        }

        try {

            if (
                class_exists('Database')
            ) {

                $databaseInstance =
                    Database::getInstance();

                $pdo =
                    $databaseInstance
                    ->getConnection();

            } else {

                return null;
            }

            $userId =
                (int) $_SESSION[
                    AURUM_SHELL_LOGIN_KEY
                ];

            $query = "

                SELECT
                    id,
                    full_name,
                    email,
                    phone,
                    profile_image,
                    is_verified,
                    account_status,
                    created_at
                FROM users
                WHERE id = :id
                LIMIT 1

            ";

            $statement =
                $pdo->prepare($query);

            $statement->execute([

                ':id' => $userId

            ]);

            $user =
                $statement->fetch(
                    PDO::FETCH_ASSOC
                );

            if (
                !$user
            ) {

                aurumShellLogoutUser();

                return null;
            }

            if (
                ($user['account_status']
                ?? '') !== 'active'
            ) {

                aurumShellLogoutUser();

                return null;
            }

            return $user;

        } catch (Throwable $exception) {

            error_log(
                'Auth User Error: ' .
                $exception->getMessage()
            );

            return null;
        }
    }
}

/* =========================================================
GET CURRENT USER ID
========================================================= */

if (
    !function_exists(
        'aurumShellGetCurrentUserId'
    )
) {

    function aurumShellGetCurrentUserId(): ?int
    {

        if (
            !aurumShellIsUserLoggedIn()
        ) {

            return null;
        }

        return
            (int) $_SESSION[
                AURUM_SHELL_LOGIN_KEY
            ];
    }
}

/* =========================================================
REMEMBER TOKEN
========================================================= */

if (
    !function_exists(
        'aurumShellGenerateRememberToken'
    )
) {

    function aurumShellGenerateRememberToken(): array
    {

        $selector =
            bin2hex(
                random_bytes(8)
            );

        $validator =
            bin2hex(
                random_bytes(32)
            );

        return [

            'selector' =>
                $selector,

            'validator' =>
                $validator,

            'hashed_validator' =>

                password_hash(
                    $validator,
                    PASSWORD_DEFAULT
                )

        ];
    }
}

/* =========================================================
BRUTE FORCE PLACEHOLDER
========================================================= */

if (
    !function_exists(
        'aurumShellCanAttemptLogin'
    )
) {

    function aurumShellCanAttemptLogin(): bool
    {

        /*
        =================================================
        FUTURE:
        RATE LIMITING
        IP BLOCKING
        DEVICE TRACKING
        =================================================
        */

        return true;
    }
}

/* =========================================================
INITIALIZE AUTH SYSTEM
========================================================= */

aurumShellInitializeSecureSession();