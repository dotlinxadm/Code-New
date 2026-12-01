<?php
// Single switch for the whole API.
//
//   'production' -> real recipients, no test overrides, no OTP bypass.
//   'test'       -> order SMS/WhatsApp redirected to test contacts,
//                   test admin emails, dev conveniences stay available.
//
// The MOVINGBAZAR_ENV (or APP_ENV) environment variable, if set, wins over this file.
// return 'test';
return 'production';
