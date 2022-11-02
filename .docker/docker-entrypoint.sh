#!/bin/ash

/usr/sbin/php-fpm --daemonize
/sbin/httpd -D FOREGROUND
