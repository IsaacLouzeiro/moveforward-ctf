#!/bin/sh
set -e
mkdir -p /var/lib/redis
# Redis started AS ROOT (the whole point: privesc vector), loopback only.
redis-server /etc/redis/redis-ctf.conf --daemonize yes
# sshd in the foreground
exec /usr/sbin/sshd -D -e
