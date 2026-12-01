-- Stripe Payment Integration Migration
-- Run this SQL once against the moviebazaar database
-- Safe to run multiple times (uses IF NOT EXISTS / column existence checks)

-- 1. Add stripe_session_id column to orders table
ALTER TABLE `orders`
    ADD COLUMN IF NOT EXISTS `stripe_session_id` VARCHAR(255) NULL DEFAULT NULL
    COMMENT 'Stripe Checkout Session ID' AFTER `telr_order_ref`;

-- 2. Add Stripe configuration columns to app_control table
ALTER TABLE `app_control`
    ADD COLUMN IF NOT EXISTS `stripe_secret_key`     VARCHAR(255) NOT NULL DEFAULT ''
    COMMENT 'Stripe secret key (sk_live_... or sk_test_...)' AFTER `telr_test_mode`,
    ADD COLUMN IF NOT EXISTS `stripe_publishable_key` VARCHAR(255) NOT NULL DEFAULT ''
    COMMENT 'Stripe publishable key (pk_live_... or pk_test_...)' AFTER `stripe_secret_key`,
    ADD COLUMN IF NOT EXISTS `stripe_webhook_secret`  VARCHAR(255) NOT NULL DEFAULT ''
    COMMENT 'Stripe webhook signing secret (whsec_...)' AFTER `stripe_publishable_key`;

-- 3. Add index on stripe_session_id for fast lookups
ALTER TABLE `orders`
    ADD INDEX IF NOT EXISTS `idx_stripe_session_id` (`stripe_session_id`);

-- Usage after running migration:
-- UPDATE app_control SET
--     stripe_secret_key      = 'sk_test_xxx',
--     stripe_publishable_key = 'pk_test_xxx',
--     stripe_webhook_secret  = 'whsec_xxx';
