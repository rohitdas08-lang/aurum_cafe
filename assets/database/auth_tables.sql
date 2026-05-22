/*
=========================================================
AURUM CAFE
ENTERPRISE AUTHENTICATION DATABASE
FILE: database/auth_tables.sql
DATABASE: MYSQL
ENGINE: InnoDB
CHARSET: utf8mb4
=========================================================
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

/*
=========================================================
USERS TABLE
=========================================================
*/

CREATE TABLE IF NOT EXISTS users (

    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    full_name VARCHAR(120) NOT NULL,

    email VARCHAR(190) UNIQUE NULL,

    phone VARCHAR(20) UNIQUE NULL,

    password_hash VARCHAR(255) NOT NULL,

    profile_image VARCHAR(255) NULL,

    account_status ENUM(
        'active',
        'inactive',
        'suspended',
        'banned'
    ) NOT NULL DEFAULT 'active',

    is_verified TINYINT(1) NOT NULL DEFAULT 0,

    last_login DATETIME NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT chk_user_contact
    CHECK (
        email IS NOT NULL
        OR phone IS NOT NULL
    )

)
ENGINE = InnoDB
DEFAULT CHARSET = utf8mb4
COLLATE = utf8mb4_unicode_ci;

/*
=========================================================
INDEXES - USERS
=========================================================
*/

CREATE INDEX idx_users_email
ON users(email);

CREATE INDEX idx_users_phone
ON users(phone);

CREATE INDEX idx_users_status
ON users(account_status);

CREATE INDEX idx_users_verified
ON users(is_verified);

/*
=========================================================
OTP VERIFICATIONS TABLE
=========================================================
*/

CREATE TABLE IF NOT EXISTS otp_verifications (

    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT UNSIGNED NOT NULL,

    otp_code VARCHAR(255) NOT NULL,

    otp_type ENUM(
        'login',
        'registration',
        'password_reset',
        'two_factor'
    ) NOT NULL DEFAULT 'login',

    delivery_method ENUM(
        'email',
        'sms'
    ) NOT NULL DEFAULT 'email',

    attempt_count INT UNSIGNED NOT NULL DEFAULT 0,

    resend_count INT UNSIGNED NOT NULL DEFAULT 0,

    is_verified TINYINT(1) NOT NULL DEFAULT 0,

    expires_at DATETIME NOT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_otp_user
    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE

)
ENGINE = InnoDB
DEFAULT CHARSET = utf8mb4
COLLATE = utf8mb4_unicode_ci;

/*
=========================================================
INDEXES - OTP
=========================================================
*/

CREATE INDEX idx_otp_user
ON otp_verifications(user_id);

CREATE INDEX idx_otp_code
ON otp_verifications(otp_code);

CREATE INDEX idx_otp_expires
ON otp_verifications(expires_at);

CREATE INDEX idx_otp_verified
ON otp_verifications(is_verified);

/*
=========================================================
PASSWORD RESETS TABLE
=========================================================
*/

CREATE TABLE IF NOT EXISTS password_resets (

    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT UNSIGNED NOT NULL,

    reset_token VARCHAR(255) NOT NULL,

    expires_at DATETIME NOT NULL,

    used_at DATETIME NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_password_reset_user
    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE

)
ENGINE = InnoDB
DEFAULT CHARSET = utf8mb4
COLLATE = utf8mb4_unicode_ci;

/*
=========================================================
INDEXES - PASSWORD RESET
=========================================================
*/

CREATE UNIQUE INDEX idx_reset_token
ON password_resets(reset_token);

CREATE INDEX idx_reset_user
ON password_resets(user_id);

CREATE INDEX idx_reset_expires
ON password_resets(expires_at);

/*
=========================================================
REMEMBER TOKENS TABLE
=========================================================
*/

CREATE TABLE IF NOT EXISTS remember_tokens (

    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT UNSIGNED NOT NULL,

    selector VARCHAR(32) NOT NULL,

    hashed_validator VARCHAR(255) NOT NULL,

    expires_at DATETIME NOT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_remember_user
    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE

)
ENGINE = InnoDB
DEFAULT CHARSET = utf8mb4
COLLATE = utf8mb4_unicode_ci;

/*
=========================================================
INDEXES - REMEMBER TOKENS
=========================================================
*/

CREATE UNIQUE INDEX idx_selector
ON remember_tokens(selector);

CREATE INDEX idx_remember_user
ON remember_tokens(user_id);

CREATE INDEX idx_remember_expiry
ON remember_tokens(expires_at);

/*
=========================================================
LOGIN LOGS TABLE
=========================================================
*/

CREATE TABLE IF NOT EXISTS login_logs (

    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT UNSIGNED NULL,

    ip_address VARCHAR(45) NOT NULL,

    user_agent TEXT NULL,

    login_status ENUM(
        'success',
        'failed',
        'blocked'
    ) NOT NULL DEFAULT 'failed',

    login_method ENUM(
        'password',
        'otp_email',
        'otp_sms',
        'remember_token'
    ) NOT NULL DEFAULT 'password',

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_login_log_user
    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE SET NULL
    ON UPDATE CASCADE

)
ENGINE = InnoDB
DEFAULT CHARSET = utf8mb4
COLLATE = utf8mb4_unicode_ci;

/*
=========================================================
INDEXES - LOGIN LOGS
=========================================================
*/

CREATE INDEX idx_login_user
ON login_logs(user_id);

CREATE INDEX idx_login_status
ON login_logs(login_status);

CREATE INDEX idx_login_method
ON login_logs(login_method);

CREATE INDEX idx_login_created
ON login_logs(created_at);

CREATE INDEX idx_login_ip
ON login_logs(ip_address);

/*
=========================================================
SECURITY SETTINGS
=========================================================
*/

SET FOREIGN_KEY_CHECKS = 1;

/*
=========================================================
END OF FILE
=========================================================
*/