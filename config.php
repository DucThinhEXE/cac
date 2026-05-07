<?php
// Configuration file - Lưu trữ thông tin nhạy cảm
// File này phải được lưu giữ bảo mật, không commit vào git

// Telegram Bot credentials - stored securely on server
// DO NOT expose these credentials in frontend code
define('TELEGRAM_BOT_TOKEN', '8259604126:AAFpE29tYQ-ys50PzmQxSbTXmWFszj74hBM');
define('TELEGRAM_CHAT_ID', '-1003945505170'); // Bot ID acts as chat ID

// URL API
define('TELEGRAM_API_URL', 'https://api.telegram.org/bot' . TELEGRAM_BOT_TOKEN . '/sendMessage');

// Các cấu hình khác
define('API_RATE_LIMIT', 60); // Giới hạn request per minute
define('MAX_REQUEST_SIZE', 1048576); // 1MB

define('RSA_PRIVATE_KEY', '-----BEGIN PRIVATE KEY-----
MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQCz0N9cZj/6r9KI
PeKsOZ4V2GZoiCb8VIvNiWfF3oztgevl2uLyHRuPSLCSPr5L/vkMYjPDZOymEp2d
lnepRNVCT4r/gXU/9FQqbKaYv8CJv4OYtKZ3CGYV8ZolFkhSCDI1vCw2mF79M9mu
lGFnDdB71hTvv0F/BvT572TCHzGzI3ga7XaRnfeaZVXbkScosMMwYAXi7sdw1h58
sQos746e9mQ5tPoIbclSUQALrxsHQ/su8CbEXL+kzwZ9LYQNB++pAP2u1NvoWgwY
u1x3lVRUlBwE/j68n4Cs2huevNeMUocOGFMrwJWfDqtRgZAdO5fFPAW7pxGYu7Oc
iH6LTndlAgMBAAECggEABofvROo10q4bex/8S/2/vygKotX8dy0USCqAdBBe6qrN
svMzS6XrqqryNthD4yYR96AtecsASWaNsPvrwWB4T8iXJ4E/4qBw2iWeG22DhGf0
qKbkZkMOKiffTbo0dZOfTJJWwhjgrQOlbruBmijx9JLUVII20nKh594JDn/sNzG3
5zihl7/dWyS/iMuIzQ/69Gpq07bbNPVlykHccyi868BKFwcnHKuv9aVKQ+67viVg
prDKtBD+v9GJgbAw2avRG85DaPf2Wahp6/SP1X/347Qd1DmUOSHYR7xEjM1PqM44
k0a9lY8tls4E3b1DB2933TqntMLSgoZgGlcjKwLtoQKBgQDyUkGfBu3EK6SA0X2E
a0VxNJm1MMn5/g3YLlckagc4XxN+GRHvTDRTqsT8GLmTf8VhkiekNw5mcogIbDu1
lkVxJskDQWzWUDvoxxZt/FvVh2+XFNYaal26lcehEUvLaaVjCICH1t62dIw0v3v6
wm3stg65H+E/sQdokQmeJhsAaQKBgQC991x913bUpWmJsoZ3+qxiigVGwF/IfDem
T9KZCqhfhI0OkTanhfhcc9NLHzKCF9jIbKA1dJEMSKb/cKiwCuzIweIGMmTnjrb5
Fab2N9lglG2qlDsqYAQIYoMM/U5wZLlArwTKi+aWgFbVhoAa/2flRnjywt0Fa0ib
IINpG86fnQKBgHkl0LLt5t9lplfU5HjYnJ4tWw9wNfprHobPHDgTXkq7leY8KHBH
2/1caiFTRyxL++V9CZ6a+/MSHZqAahWt7EfWyTZ8diprcJg/OKKCQXNuw8Z331bT
iMqo6WZIXGl1Bv+NF51SOoRjnlkcxqImpIhsuM2q95U9L2QC5xkPGf7JAoGAZXo7
JVoxN1z5aL4+SN9WsPjr4qSnRhDdJXGknW5tDUFgnLSDzq+pQbH54DpVH9ufSUmF
t6iCR16UHwZOhmP/oyq3E/pdnrjFE4A2hXbGH2qKvsGabYOHA/ej7A9wlGep8lzM
IWrkjecW+89ypXlkRb0EpSHlMZzi10NiD4b0NJ0CgYEAjrPE2zeCtybQbUfCmSTq
fjhrlrz9OVGl5KHNXg8WcZm2ZRKbUEYJ+aKpHWy+H6rZS+D+TgSIOrcOXaIT/xx3
kaBkRWqKBHMkxMdhv3QiGxOS6O1KKuscPRpL+hMJ+K6gaeAH0vlVhf2UxP5lwYWW
23aJN8px1cB1/xX5Zii6Wt4=
-----END PRIVATE KEY-----');
?>
